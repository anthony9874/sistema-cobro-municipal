<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recibo;
use App\Models\Contribuyente;
use App\Services\DeudaService;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $fechaDesde = $request->fecha_desde ?? now()->startOfMonth()->format('Y-m-d');
        $fechaHasta = $request->fecha_hasta ?? now()->format('Y-m-d');

        $cobranzaDiaria = Recibo::where('estado', 'pagado')
            ->whereDate('fecha_emision', '>=', $fechaDesde)
            ->whereDate('fecha_emision', '<=', $fechaHasta)
            ->selectRaw('DATE(fecha_emision) as fecha, COUNT(*) as cantidad, SUM(total) as total')
            ->groupBy('fecha')
            ->orderBy('fecha', 'desc')
            ->get();

        $totalPeriodo = $cobranzaDiaria->sum('total');
        $totalRecibos = $cobranzaDiaria->sum('cantidad');

        $cobranzaMensual = Recibo::where('estado', 'pagado')
            ->whereYear('fecha_emision', now()->year)
            ->selectRaw('MONTH(fecha_emision) as mes, COUNT(*) as cantidad, SUM(total) as total')
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        return view('reportes.index', compact(
            'cobranzaDiaria', 'totalPeriodo', 'totalRecibos',
            'cobranzaMensual', 'fechaDesde', 'fechaHasta'
        ));
    }

 public function morosidad()
{
    set_time_limit(0);
    ini_set('memory_limit', '256M');
    
    $deudaService = new DeudaService();
        $contribuyentes = Contribuyente::with('categoria')
            ->where('estado', 'activo')
            ->get();

        $morosos = [];

        foreach ($contribuyentes as $contribuyente) {
            try {
                $deuda = $deudaService->calcularDeuda($contribuyente);
                if (count($deuda) > 0) {
                    $morosos[] = [
                        'contribuyente' => $contribuyente,
                        'meses'         => count($deuda),
                        'total_deuda'   => array_sum(array_column($deuda, 'subtotal')),
                        'desde'         => $deuda[0]['nombre'],
                    ];
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        usort($morosos, fn($a, $b) => $b['meses'] - $a['meses']);

        $totalMorosos     = count($morosos);
        $totalDeudaGlobal = array_sum(array_column($morosos, 'total_deuda'));

        return view('reportes.morosidad', compact('morosos', 'totalMorosos', 'totalDeudaGlobal'));
    }
}