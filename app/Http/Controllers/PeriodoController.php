<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Periodo;
use App\Models\LogSistema;

class PeriodoController extends Controller
{
    public function index()
    {
        $periodos = Periodo::orderBy('anio', 'desc')->orderBy('mes', 'desc')->paginate(24);
        return view('periodos.index', compact('periodos'));
    }

    public function create()
    {
        // Sugerir el siguiente período automáticamente
        $ultimo = Periodo::orderBy('anio', 'desc')->orderBy('mes', 'desc')->first();

        if ($ultimo) {
            $mes  = $ultimo->mes == 12 ? 1 : $ultimo->mes + 1;
            $anio = $ultimo->mes == 12 ? $ultimo->anio + 1 : $ultimo->anio;
        } else {
            $mes  = now()->month;
            $anio = now()->year;
        }

        return view('periodos.create', compact('mes', 'anio'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'anio' => 'required|integer|min:2000|max:2100',
            'mes'  => 'required|integer|min:1|max:12',
        ], [
            'anio.required' => 'El año es obligatorio.',
            'mes.required'  => 'El mes es obligatorio.',
        ]);

        // Verificar que no exista ya ese período
        $existe = Periodo::where('anio', $request->anio)
                         ->where('mes', $request->mes)
                         ->exists();

        if ($existe) {
            return back()->withErrors(['mes' => 'Ese período ya existe.']);
        }

        $nombreMes = Periodo::nombreMes($request->mes);
        $fechaInicio = \Carbon\Carbon::createFromDate($request->anio, $request->mes, 1);
        $fechaFin    = $fechaInicio->copy()->endOfMonth();

        $periodo = Periodo::create([
            'anio'        => $request->anio,
            'mes'         => $request->mes,
            'nombre'      => $nombreMes . ' ' . $request->anio,
            'fecha_inicio' => $fechaInicio->toDateString(),
            'fecha_fin'    => $fechaFin->toDateString(),
            'estado'      => 'abierto',
        ]);

        LogSistema::registrar('crear', 'periodos', $periodo->id,
            'Período creado: ' . $periodo->nombre);

        return redirect()->route('periodos.index')
            ->with('success', 'Período ' . $periodo->nombre . ' creado correctamente.');
    }

    public function cerrar($id)
    {
        $periodo = Periodo::findOrFail($id);
        $periodo->update(['estado' => 'cerrado']);

        LogSistema::registrar('editar', 'periodos', $id,
            'Período cerrado: ' . $periodo->nombre);

        return back()->with('success', 'Período ' . $periodo->nombre . ' cerrado.');
    }

    public function abrir($id)
    {
        $periodo = Periodo::findOrFail($id);
        $periodo->update(['estado' => 'abierto']);

        LogSistema::registrar('editar', 'periodos', $id,
            'Período reabierto: ' . $periodo->nombre);

        return back()->with('success', 'Período ' . $periodo->nombre . ' reabierto.');
    }

    public function generarMasivo(Request $request)
    {
        $request->validate([
            'anio'      => 'required|integer|min:2000|max:2100',
            'mes_desde' => 'required|integer|min:1|max:12',
            'mes_hasta' => 'required|integer|min:1|max:12',
        ]);

        $creados = 0;
        for ($mes = $request->mes_desde; $mes <= $request->mes_hasta; $mes++) {
            $existe = Periodo::where('anio', $request->anio)->where('mes', $mes)->exists();
            if (!$existe) {
                $fechaInicio = \Carbon\Carbon::createFromDate($request->anio, $mes, 1);
                Periodo::create([
                    'anio'         => $request->anio,
                    'mes'          => $mes,
                    'nombre'       => Periodo::nombreMes($mes) . ' ' . $request->anio,
                    'fecha_inicio' => $fechaInicio->toDateString(),
                    'fecha_fin'    => $fechaInicio->copy()->endOfMonth()->toDateString(),
                    'estado'       => 'abierto',
                ]);
                $creados++;
            }
        }

        return back()->with('success', $creados . ' períodos creados correctamente.');
    }
}