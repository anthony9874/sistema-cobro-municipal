<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contribuyente;
use App\Models\Categoria;
use App\Models\HistorialCategoria;
use App\Models\LogSistema;

class ContribuyenteController extends Controller
{
    public function index(Request $request)
    {
        $query = Contribuyente::with('categoria');

        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%')
                  ->orWhere('codigo', 'like', '%' . $request->buscar . '%');
        }

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $contribuyentes = $query->orderBy('nombre')->paginate(20);
        $categorias     = Categoria::where('estado', 'activo')->get();

        return view('contribuyentes.index', compact('contribuyentes', 'categorias'));
    }

    public function create()
    {
        $categorias = Categoria::where('estado', 'activo')->get();
        return view('contribuyentes.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo'             => 'required|unique:contribuyentes,codigo',
            'nombre'             => 'required|max:200',
            'direccion'          => 'nullable|max:300',
            'numero_direccion'   => 'nullable|max:20',
            'telefono'           => 'nullable|max:20',
            'categoria_id'       => 'required|exists:categorias,id',
            'fecha_inicio_cobro' => 'required|date',
            'estado'             => 'required|in:activo,inactivo',
        ], [
            'codigo.required'           => 'El código es obligatorio.',
            'codigo.unique'             => 'Este código ya existe.',
            'nombre.required'           => 'El nombre es obligatorio.',
            'categoria_id.required'     => 'Selecciona una categoría.',
            'fecha_inicio_cobro.required' => 'La fecha de inicio de cobro es obligatoria.',
        ]);

        $contribuyente = Contribuyente::create($request->all());

        // Crear historial de categoría inicial
        HistorialCategoria::create([
            'contribuyente_id' => $contribuyente->id,
            'categoria_id'     => $contribuyente->categoria_id,
            'fecha_inicio'     => $contribuyente->fecha_inicio_cobro,
            'fecha_fin'        => null,
        ]);

        LogSistema::registrar('crear', 'contribuyentes', $contribuyente->id,
            'Contribuyente creado: ' . $contribuyente->nombre);

        return redirect()->route('contribuyentes.index')
            ->with('success', 'Contribuyente registrado correctamente.');
    }

    public function show($id)
    {
        $contribuyente = Contribuyente::with(['categoria', 'historialCategorias.categoria', 'recibos'])->findOrFail($id);
        return view('contribuyentes.show', compact('contribuyente'));
    }

    public function edit($id)
    {
        $contribuyente = Contribuyente::findOrFail($id);
        $categorias    = Categoria::where('estado', 'activo')->get();
        return view('contribuyentes.edit', compact('contribuyente', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $contribuyente = Contribuyente::findOrFail($id);

        $request->validate([
            'codigo'             => 'required|unique:contribuyentes,codigo,' . $id,
            'nombre'             => 'required|max:200',
            'direccion'          => 'nullable|max:300',
            'numero_direccion'   => 'nullable|max:20',
            'telefono'           => 'nullable|max:20',
            'categoria_id'       => 'required|exists:categorias,id',
            'fecha_inicio_cobro' => 'required|date',
            'estado'             => 'required|in:activo,inactivo',
        ]);

        // Si cambia la categoría, actualizar historial
        if ($contribuyente->categoria_id != $request->categoria_id) {
            // Cerrar categoría anterior
            HistorialCategoria::where('contribuyente_id', $id)
                ->whereNull('fecha_fin')
                ->update(['fecha_fin' => now()->toDateString()]);

            // Abrir nueva categoría
            HistorialCategoria::create([
                'contribuyente_id' => $id,
                'categoria_id'     => $request->categoria_id,
                'fecha_inicio'     => now()->toDateString(),
                'fecha_fin'        => null,
            ]);

            LogSistema::registrar('cambio_categoria', 'contribuyentes', $id,
                'Categoría cambiada de ' . $contribuyente->categoria->nombre .
                ' a ' . Categoria::find($request->categoria_id)->nombre);
        }

        $contribuyente->update($request->all());

        LogSistema::registrar('editar', 'contribuyentes', $id,
            'Contribuyente editado: ' . $contribuyente->nombre);

        return redirect()->route('contribuyentes.index')
            ->with('success', 'Contribuyente actualizado correctamente.');
    }

    public function destroy($id)
    {
        $contribuyente = Contribuyente::findOrFail($id);

        if ($contribuyente->recibos()->count() > 0) {
            return back()->with('error', 'No se puede eliminar un contribuyente con recibos registrados. Cámbialo a inactivo.');
        }

        $contribuyente->delete();

        LogSistema::registrar('eliminar', 'contribuyentes', $id,
            'Contribuyente eliminado: ' . $contribuyente->nombre);

        return redirect()->route('contribuyentes.index')
            ->with('success', 'Contribuyente eliminado.');
    }
    public function cortes($id)
    {
        $contribuyente = Contribuyente::findOrFail($id);
        $cortes = $contribuyente->cortesServicio()->orderBy('fecha_inicio', 'desc')->get();
        return view('contribuyentes.cortes', compact('contribuyente', 'cortes'));
    }

    public function storeCorte(Request $request, $id)
    {
        $contribuyente = Contribuyente::findOrFail($id);
        $request->validate([
            'tipo'         => 'required|in:temporal,deuda',
            'fecha_inicio' => 'required|date',
            'motivo'       => 'nullable|max:500',
        ]);

        \App\Models\CorteServicio::create([
            'contribuyente_id' => $id,
            'tipo'             => $request->tipo,
            'fecha_inicio'     => $request->fecha_inicio,
            'motivo'           => $request->motivo,
            'usuario_id'       => auth()->id(),
        ]);

        LogSistema::registrar('crear', 'cortes_servicio', $id, 'Corte registrado: ' . $request->tipo);
        return back()->with('success', 'Corte registrado correctamente.');
    }

    public function cerrarCorte($contribuyenteId, $corteId)
    {
        $corte = \App\Models\CorteServicio::findOrFail($corteId);
        $corte->update(['fecha_fin' => now()->toDateString()]);
        LogSistema::registrar('editar', 'cortes_servicio', $corteId, 'Corte cerrado — servicio reactivado');
        return back()->with('success', 'Servicio reactivado correctamente.');
    }

    public function exoneraciones($id)
    {
        $contribuyente = Contribuyente::findOrFail($id);
        $exoneraciones = $contribuyente->exoneraciones()->with('concepto')->orderBy('fecha_inicio', 'desc')->get();
        $conceptos     = \App\Models\Concepto::where('estado', 'activo')->get();
        return view('contribuyentes.exoneraciones', compact('contribuyente', 'exoneraciones', 'conceptos'));
    }

    public function storeExoneracion(Request $request, $id)
    {
        $request->validate([
            'concepto_id'  => 'required|exists:conceptos,id',
            'fecha_inicio' => 'required|date',
            'motivo'       => 'nullable|max:500',
        ]);

        \App\Models\Exoneracion::create([
            'contribuyente_id' => $id,
            'concepto_id'      => $request->concepto_id,
            'fecha_inicio'     => $request->fecha_inicio,
            'motivo'           => $request->motivo,
            'usuario_id'       => auth()->id(),
        ]);

        LogSistema::registrar('crear', 'exoneraciones', $id, 'Exoneración registrada');
        return back()->with('success', 'Exoneración registrada correctamente.');
    }

    public function cerrarExoneracion($contribuyenteId, $exoId)
    {
        $exo = \App\Models\Exoneracion::findOrFail($exoId);
        $exo->update(['fecha_fin' => now()->toDateString()]);
        LogSistema::registrar('editar', 'exoneraciones', $exoId, 'Exoneración terminada');
        return back()->with('success', 'Exoneración terminada correctamente.');
    }
}