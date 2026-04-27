@extends('layouts.app')

@section('titulo', 'Editar Contribuyente')
@section('subtitulo', $contribuyente->nombre)

@section('topbar_actions')
  <a href="{{ route('contribuyentes.index') }}" class="btn btn-outline">
    ← Volver a la lista
  </a>
@endsection

@section('content')

<div class="card">
  <div class="card-header">
    <span class="card-title">Editar Datos</span>
    <span style="font-size:12px; color:var(--text-dim)">Código: {{ str_pad($contribuyente->codigo, 5, '0', STR_PAD_LEFT) }}</span>
  </div>
  <div class="card-body">

    <form method="POST" action="{{ route('contribuyentes.update', $contribuyente->id) }}">
      @csrf
      @method('PUT')

      <div class="form-grid">

        <div class="form-group">
          <label class="form-label">Código *</label>
          <input type="text" name="codigo" class="form-input {{ $errors->has('codigo') ? 'error' : '' }}" value="{{ old('codigo', $contribuyente->codigo) }}">
          @error('codigo')<span class="form-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">Estado *</label>
          <select name="estado" class="form-input">
            <option value="activo"   {{ old('estado', $contribuyente->estado) == 'activo'   ? 'selected' : '' }}>Activo</option>
            <option value="inactivo" {{ old('estado', $contribuyente->estado) == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
          </select>
        </div>

        <div class="form-group full">
          <label class="form-label">Nombre completo / Razón Social *</label>
          <input type="text" name="nombre" class="form-input {{ $errors->has('nombre') ? 'error' : '' }}" value="{{ old('nombre', $contribuyente->nombre) }}" style="text-transform:uppercase">
          @error('nombre')<span class="form-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">Calle / Avenida</label>
          <input type="text" name="direccion" class="form-input" value="{{ old('direccion', $contribuyente->direccion) }}" style="text-transform:uppercase">
        </div>

        <div class="form-group">
          <label class="form-label">Número de dirección</label>
          <input type="text" name="numero_direccion" class="form-input" value="{{ old('numero_direccion', $contribuyente->numero_direccion) }}">
        </div>

        <div class="form-group">
          <label class="form-label">Teléfono</label>
          <input type="text" name="telefono" class="form-input" value="{{ old('telefono', $contribuyente->telefono) }}">
        </div>

        <div class="form-group">
          <label class="form-label">DNI</label>
          <input type="text" name="dni" class="form-input" value="{{ old('dni', $contribuyente->dni) }}">
        </div>

        <div class="form-group">
          <label class="form-label">Categoría *</label>
          <select name="categoria_id" class="form-input {{ $errors->has('categoria_id') ? 'error' : '' }}">
            @foreach($categorias as $cat)
              <option value="{{ $cat->id }}" {{ old('categoria_id', $contribuyente->categoria_id) == $cat->id ? 'selected' : '' }}>
                {{ $cat->nombre }}
              </option>
            @endforeach
          </select>
          @error('categoria_id')<span class="form-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">Fecha inicio de cobro *</label>
          <input type="date" name="fecha_inicio_cobro" class="form-input {{ $errors->has('fecha_inicio_cobro') ? 'error' : '' }}" value="{{ old('fecha_inicio_cobro', $contribuyente->fecha_inicio_cobro->format('Y-m-d')) }}">
          @error('fecha_inicio_cobro')<span class="form-error">{{ $message }}</span>@enderror
        </div>

      </div>

      <div style="margin-top:28px; display:flex; gap:12px">
        <button type="submit" class="btn btn-gold">Guardar Cambios</button>
        <a href="{{ route('contribuyentes.show', $contribuyente->id) }}" class="btn btn-outline">Cancelar</a>
      </div>

    </form>
  </div>
</div>

@endsection