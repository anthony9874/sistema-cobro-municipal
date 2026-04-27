<?php

namespace App\Services;

use App\Models\Contribuyente;
use App\Models\Periodo;
use App\Models\Tarifa;
use App\Models\Concepto;
use App\Models\Exoneracion;
use Carbon\Carbon;

class DeudaService
{
    public function calcularDeuda(Contribuyente $contribuyente): array
    {
        if ($contribuyente->estado === 'inactivo') {
            return [];
        }

        if ($contribuyente->tieneCortActivo()) {
            return [];
        }

        $periodos = Periodo::where('estado', 'abierto')
            ->where('fecha_inicio', '>=', $contribuyente->fecha_inicio_cobro->startOfMonth()->toDateString())
            ->where('fecha_inicio', '<=', Carbon::now()->startOfMonth())
            ->orderBy('anio', 'asc')
            ->orderBy('mes', 'asc')
            ->get();

        $mesesDeuda = [];

        foreach ($periodos as $periodo) {
          // Verificar si ya pagó este período buscando en los períodos del recibo
$pagado = false;
$recibos = $contribuyente->recibos()
    ->where('estado', 'pagado')
    ->get();

foreach ($recibos as $recibo) {
    // Verificar si el período está dentro del rango del recibo
    $periodoDesde = Periodo::where('nombre', $recibo->periodo_desde)->first();
    $periodoHasta = Periodo::where('nombre', $recibo->periodo_hasta)->first();

    if ($periodoDesde && $periodoHasta) {
        if ($periodo->anio > $periodoDesde->anio ||
           ($periodo->anio == $periodoDesde->anio && $periodo->mes >= $periodoDesde->mes)) {
            if ($periodo->anio < $periodoHasta->anio ||
               ($periodo->anio == $periodoHasta->anio && $periodo->mes <= $periodoHasta->mes)) {
                $pagado = true;
                break;
            }
        }
    }
}

            if (!$pagado) {
                $fechaPeriodo = $periodo->fecha_inicio;
                $categoria    = $this->getCategoriaEnFecha($contribuyente, $fechaPeriodo);
                $conceptos    = $this->getConceptosConTarifa($categoria->id, $fechaPeriodo, $contribuyente->id, $periodo->id);

                if (!empty($conceptos)) {
                    $subtotal = array_sum(array_column($conceptos, 'precio'));
                    $mesesDeuda[] = [
                        'periodo_id' => $periodo->id,
                        'periodo'    => $periodo,
                        'nombre'     => $periodo->nombre,
                        'categoria'  => $categoria,
                        'conceptos'  => $conceptos,
                        'subtotal'   => $subtotal,
                    ];
                }
            }
        }

        return $mesesDeuda;
    }

    private function getCategoriaEnFecha(Contribuyente $contribuyente, $fecha)
    {
        $historial = $contribuyente->historialCategorias()
            ->where('fecha_inicio', '<=', $fecha)
            ->where(function($q) use ($fecha) {
                $q->whereNull('fecha_fin')
                  ->orWhere('fecha_fin', '>=', $fecha);
            })
            ->orderBy('fecha_inicio', 'desc')
            ->first();

        return $historial ? $historial->categoria : $contribuyente->categoria;
    }

    private function getConceptosConTarifa($categoriaId, $fecha, $contribuyenteId, $periodoId)
    {
        $conceptos = Concepto::where('estado', 'activo')
            ->orderBy('orden')
            ->get();

        $resultado = [];

        foreach ($conceptos as $concepto) {
            $exonerado = Exoneracion::where('contribuyente_id', $contribuyenteId)
                ->where('concepto_id', $concepto->id)
                ->where('fecha_inicio', '<=', $fecha)
                ->where(function($q) use ($fecha) {
                    $q->whereNull('fecha_fin')
                      ->orWhere('fecha_fin', '>=', $fecha);
                })
                ->exists();

            if ($exonerado) continue;

            $tarifa = Tarifa::where('categoria_id', $categoriaId)
                ->where('concepto_id', $concepto->id)
                ->where('vigente_desde', '<=', $fecha)
                ->where(function($q) use ($fecha) {
                    $q->whereNull('vigente_hasta')
                      ->orWhere('vigente_hasta', '>=', $fecha);
                })
                ->first();

            if ($tarifa) {
                $resultado[] = [
                    'concepto_id' => $concepto->id,
                    'concepto'    => $concepto,
                    'tarifa_id'   => $tarifa->id,
                    'precio'      => $tarifa->precio,
                    'periodo_id'  => $periodoId,
                ];
            }
        }

        return $resultado;
    }

    public function calcularTotalPago(array $mesesSeleccionados): array
    {
        $conceptosAgrupados = [];
        $subtotal = 0;

        foreach ($mesesSeleccionados as $mes) {
            foreach ($mes['conceptos'] as $concepto) {
                $key = $concepto['concepto_id'] . '_' . $concepto['tarifa_id'];

                if (!isset($conceptosAgrupados[$key])) {
                    $conceptosAgrupados[$key] = [
                        'concepto_id'  => $concepto['concepto_id'],
                        'concepto'     => $concepto['concepto'],
                        'tarifa_id'    => $concepto['tarifa_id'],
                        'precio_unit'  => $concepto['precio'],
                        'meses'        => 0,
                        'monto'        => 0,
                        'periodos_ids' => [],
                    ];
                }

                $conceptosAgrupados[$key]['meses']++;
                $conceptosAgrupados[$key]['monto'] += $concepto['precio'];
                $conceptosAgrupados[$key]['periodos_ids'][] = $concepto['periodo_id'];
                $subtotal += $concepto['precio'];
            }
        }

        return [
            'conceptos' => array_values($conceptosAgrupados),
            'subtotal'  => round($subtotal, 2),
        ];
    }
}