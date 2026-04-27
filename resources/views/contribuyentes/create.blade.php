@extends('layouts.app')

@section('titulo', 'Nuevo Contribuyente')
@section('subtitulo', 'Registrar nuevo contribuyente en el padrón')

@section('topbar_actions')
  <a href="{{ route('contribuyentes.index') }}" class="btn btn-outline">
    ← Volver a la lista
  </a>
@endsection

@section('content')

<div class="card">
  <div class="card-header">
    <span class="card-title">Datos del Contribuyente</span>
  </div>
  <div class="card-body">

    <form method="POST" action="{{ route('contribuyentes.store') }}">
      @csrf

      <div class="form-grid">

        <div class="form-group">
          <label class="form-label">Código *</label>
          <input
            type="text"
            name="codigo"
            class="form-input {{ $errors->has('codigo') ? 'error' : '' }}"
            value="{{ old('codigo') }}"
            placeholder="Ej: 1, 2, 285..."
          >
          @error('codigo')
            <span class="form-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label class="form-label">Estado *</label>
          <select name="estado" class="form-input {{ $errors->has('estado') ? 'error' : '' }}">
            <option value="activo"   {{ old('estado', 'activo') == 'activo'   ? 'selected' : '' }}>Activo</option>
            <option value="inactivo" {{ old('estado') == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
          </select>
          @error('estado')
            <span class="form-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group full">
          <label class="form-label">Nombre completo / Razón Social *</label>
          <input
            type="text"
            name="nombre"
            class="form-input {{ $errors->has('nombre') ? 'error' : '' }}"
            value="{{ old('nombre') }}"
            placeholder="Apellidos y nombres o razón social"
            style="text-transform:uppercase"
          >
          @error('nombre')
            <span class="form-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label class="form-label">Calle / Avenida</label>
          <input
            type="text"
            name="direccion"
            class="form-input"
            value="{{ old('direccion') }}"
            placeholder="Ej: JR ICA, AV. LEGUIA"
            style="text-transform:uppercase"
          >
        </div>

        <div class="form-group">
          <label class="form-label">Número de dirección</label>
          <input
            type="text"
            name="numero_direccion"
            class="form-input"
            value="{{ old('numero_direccion', '0') }}"
            placeholder="Ej: 108 (0 si no tiene)"
          >
        </div>

        <div class="form-group">
          <label class="form-label">Teléfono</label>
          <input
            type="text"
            name="telefono"
            class="form-input"
            value="{{ old('telefono') }}"
            placeholder="Opcional"
          >
        </div>

        <div class="form-group">
          <label class="form-label">DNI</label>
          <input
            type="text"
            name="dni"
            class="form-input"
            value="{{ old('dni') }}"
            placeholder="Opcional"
          >
        </div>

        <div class="form-group">
          <label class="form-label">Categoría *</label>
          <select name="categoria_id" class="form-input {{ $errors->has('categoria_id') ? 'error' : '' }}">
            <option value="">Seleccionar categoría...</option>
            @foreach($categorias as $cat)
              <option value="{{ $cat->id }}" {{ old('categoria_id') == $cat->id ? 'selected' : '' }}>
                {{ $cat->nombre }}
              </option>
            @endforeach
          </select>
          @error('categoria_id')
            <span class="form-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label class="form-label">Fecha inicio de cobro *</label>
          <input
            type="date"
            name="fecha_inicio_cobro"
            class="form-input {{ $errors->has('fecha_inicio_cobro') ? 'error' : '' }}"
            value="{{ old('fecha_inicio_cobro') }}"
          >
          @error('fecha_inicio_cobro')
            <span class="form-error">{{ $message }}</span>
          @enderror
        </div>

      </div>

      <div style="margin-top:28px; display:flex; gap:12px">
        <button type="submit" class="btn btn-gold">Guardar Contribuyente</button>
        <a href="{{ route('contribuyentes.index') }}" class="btn btn-outline">Cancelar</a>
      </div>

    </form>
  </div>
</div>

@endsection