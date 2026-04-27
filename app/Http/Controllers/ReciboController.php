<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recibo;
use App\Models\Contribuyente;
use App\Models\LogSistema;

class ReciboController extends Controller
{
    public function index(Request $request)
    {
        $query = Recibo::with(['contribuyente', 'usuario'])->orderBy('fecha_emision', 'desc');

        if ($request->filled('buscar')) {
            $query->where(function($q) use ($request) {
                $q->where('numero_recibo', 'like', '%' . $request->buscar . '%')
                  ->orWhereHas('contribuyente', function($q2) use ($request) {
                      $q2->where('nombre', 'like', '%' . $request->buscar . '%');
                  });
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha_emision', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha_emision', '<=', $request->fecha_hasta);
        }

        $recibos = $query->paginate(20);

        $totalHoy = Recibo::where('estado', 'pagado')
            ->whereDate('fecha_emision', today())
            ->sum('total');

        $totalMes = Recibo::where('estado', 'pagado')
            ->whereMonth('fecha_emision', now()->month)
            ->whereYear('fecha_emision', now()->year)
            ->sum('total');

        return view('historial.index', compact('recibos', 'totalHoy', 'totalMes'));
    }

    public function show($id)
    {
        $recibo = Recibo::with([
            'contribuyente.categoria',
            'detalles.concepto',
            'usuario',
            'usuarioAnulacion'
        ])->findOrFail($id);

        $config = [
            'nombre_municipalidad' => \App\Models\Configuracion::get('nombre_municipalidad'),
            'ruc'                  => \App\Models\Configuracion::get('ruc'),
            'direccion'            => \App\Models\Configuracion::get('direccion'),
            'nombre_alcalde'       => \App\Models\Configuracion::get('nombre_alcalde'),
            'cargo_alcalde'        => \App\Models\Configuracion::get('cargo_alcalde'),
            'ordenanza_vigente'    => \App\Models\Configuracion::get('ordenanza_vigente'),
        ];

        return view('cobro.recibo', compact('recibo', 'config'));
    }

    public function anular(Request $request, $id)
    {
        if (!auth()->user()->isAdmin()) {
            return back()->with('error', 'Solo el administrador puede anular recibos.');
        }

        $request->validate([
            'motivo_anulacion' => 'required|min:10',
        ], [
            'motivo_anulacion.required' => 'El motivo de anulación es obligatorio.',
            'motivo_anulacion.min'      => 'El motivo debe tener al menos 10 caracteres.',
        ]);

        $recibo = Recibo::findOrFail($id);

        if ($recibo->estado === 'anulado') {
            return back()->with('error', 'Este recibo ya está anulado.');
        }

        $recibo->update([
            'estado'           => 'anulado',
            'motivo_anulacion' => $request->motivo_anulacion,
            'usuario_anulacion' => auth()->id(),
            'fecha_anulacion'  => now(),
        ]);

        LogSistema::registrar('anular', 'recibos', $recibo->id,
            'Recibo ' . $recibo->numero_recibo . ' anulado. Motivo: ' . $request->motivo_anulacion);

        return back()->with('success', 'Recibo ' . $recibo->numero_recibo . ' anulado correctamente.');
    }

    public function confirmarPago(Request $request, $id)
{
    $request->validate([
        'nro_recibo_caja' => 'required|string|max:50',
    ]);

    $recibo = Recibo::findOrFail($id);

    if ($recibo->estado !== 'pendiente') {
        return back()->with('error', 'Este recibo ya fue procesado.');
    }

    $recibo->update([
        'estado'          => 'pagado',
        'nro_recibo_caja' => $request->nro_recibo_caja,
        'fecha_emision'   => now(),
    ]);

    LogSistema::registrar('confirmar_pago', 'recibos', $recibo->id,
        'Recibo ' . $recibo->numero_recibo . ' confirmado. Caja: ' . $request->nro_recibo_caja);

    return redirect()->route('historial.show', $recibo->id)
        ->with('success', 'Pago confirmado correctamente.');
}
}