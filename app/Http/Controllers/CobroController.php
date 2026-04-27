<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contribuyente;
use App\Models\Recibo;
use App\Models\ReciboDetalle;
use App\Models\Periodo;
use App\Models\Configuracion;
use App\Models\LogSistema;
use App\Services\DeudaService;
use Carbon\Carbon;

class CobroController extends Controller
{
    protected $deudaService;

    public function __construct(DeudaService $deudaService)
    {
        $this->deudaService = $deudaService;
    }

    public function buscar(Request $request)
    {
        $contribuyentes = collect();

        if ($request->filled('q')) {
            $contribuyentes = Contribuyente::with('categoria')
                ->where('estado', 'activo')
                ->where(function($query) use ($request) {
                    $query->where('nombre', 'like', '%' . $request->q . '%')
                          ->orWhere('codigo', 'like', '%' . $request->q . '%');
                })
                ->limit(10)
                ->get();
        }

        return view('cobro.buscar', compact('contribuyentes'));
    }

    public function deuda($contribuyenteId)
    {
        $contribuyente = Contribuyente::with('categoria')->findOrFail($contribuyenteId);

        if ($contribuyente->estado === 'inactivo') {
            return redirect()->route('cobro.buscar')
                ->with('error', 'Este contribuyente está inactivo.');
        }

        $mesesDeuda = $this->deudaService->calcularDeuda($contribuyente);

        return view('cobro.deuda', compact('contribuyente', 'mesesDeuda'));
    }

    public function generarRecibo(Request $request, $contribuyenteId)
    {
        $request->validate([
    'meses_seleccionados'   => 'required|array|min:1',
    'mora_intereses'        => 'nullable|numeric|min:0',
    ], [
            'meses_seleccionados.required' => 'Debes seleccionar al menos un mes.',
        ]);

        $contribuyente      = Contribuyente::findOrFail($contribuyenteId);
        $mesesDeuda         = $this->deudaService->calcularDeuda($contribuyente);
        $mesesIds           = $request->meses_seleccionados;

        $mesesSeleccionados = array_values(array_filter($mesesDeuda, function($m) use ($mesesIds) {
            return in_array($m['periodo_id'], $mesesIds);
        }));

        $calculo    = $this->deudaService->calcularTotalPago($mesesSeleccionados);
        $mora       = floatval($request->mora_intereses ?? 0);
        $total      = $calculo['subtotal'] + $mora;

        $anio       = now()->year;
        $numero     = Recibo::generarNumero($anio);

        $primerPeriodo = Periodo::find($mesesSeleccionados[0]['periodo_id']);
        $ultimoPeriodo = Periodo::find($mesesSeleccionados[count($mesesSeleccionados)-1]['periodo_id']);

     $recibo = Recibo::create([
    'numero_correlativo' => $numero['correlativo'],
    'anio'               => $anio,
    'numero_recibo'      => $numero['numero_recibo'],
    'nro_recibo_caja'    => null,
    'contribuyente_id'   => $contribuyente->id,
    'usuario_id'         => auth()->id(),
    'estado'             => 'pendiente',
    'periodo_desde'      => $primerPeriodo->nombre,
    'periodo_hasta'      => $ultimoPeriodo->nombre,
    'meses_pagados'      => count($mesesSeleccionados),
    'subtotal'           => $calculo['subtotal'],
    'mora_intereses'     => $mora,
    'total'              => $total,
    'fecha_emision'      => now(),
    'ultimo_dia_pago'    => Carbon::now()->endOfMonth()->toDateString(),
]);

        foreach ($calculo['conceptos'] as $detalle) {
            ReciboDetalle::create([
                'recibo_id'   => $recibo->id,
                'concepto_id' => $detalle['concepto_id'],
                'tarifa_id'   => $detalle['tarifa_id'],
                'precio_unit' => $detalle['precio_unit'],
                'meses'       => $detalle['meses'],
                'monto'       => $detalle['monto'],
            ]);
        }

        LogSistema::registrar('crear', 'recibos', $recibo->id,
            'Recibo ' . $recibo->numero_recibo . ' generado por S/. ' . $total);

        return redirect()->route('cobro.recibo', $recibo->id)
            ->with('success', 'Recibo generado correctamente.');
    }

    public function verRecibo($reciboId)
    {
        $recibo = Recibo::with([
            'contribuyente.categoria',
            'detalles.concepto',
            'usuario'
        ])->findOrFail($reciboId);

        $config = [
            'nombre_municipalidad' => Configuracion::get('nombre_municipalidad'),
            'ruc'                  => Configuracion::get('ruc'),
            'direccion'            => Configuracion::get('direccion'),
            'nombre_alcalde'       => Configuracion::get('nombre_alcalde'),
            'cargo_alcalde'        => Configuracion::get('cargo_alcalde'),
            'ordenanza_vigente'    => Configuracion::get('ordenanza_vigente'),
        ];

        return view('cobro.recibo', compact('recibo', 'config'));
    }
}