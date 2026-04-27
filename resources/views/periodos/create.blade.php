@extends('layouts.app')

@section('titulo', 'Nuevo Período')
@section('subtitulo', 'Crear período de cobro')

@section('topbar_actions')
  <a href="{{ route('periodos.index') }}" class="btn btn-outline">← Volver</a>
@endsection

@section('content')

<div class="card">
  <div class="card-header">
    <span class="card-title">Datos del Período</span>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('periodos.store') }}">
      @csrf
      <div class="form-grid">

        <div class="form-group">
          <label class="form-label">Año *</label>
          <input type="number" name="anio" class="form-input {{ $errors->has('anio') ? 'error' : '' }}"
            value="{{ old('anio', $anio) }}" min="2000" max="2100">
          @error('anio')<span class="form-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">Mes *</label>
          <select name="mes" class="form-input {{ $errors->has('mes') ? 'error' : '' }}">
            @foreach(['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'] as $i => $m)
              <option value="{{ $i+1 }}" {{ old('mes', $mes) == $i+1 ? 'selected' : '' }}>{{ $m }}</option>
            @endforeach
          </select>
          @error('mes')<span class="form-error">{{ $message }}</span>@enderror
        </div>

      </div>

      <div style="margin-top:28px;display:flex;gap:12px">
        <button type="submit" class="btn btn-gold">Crear Período</button>
        <a href="{{ route('periodos.index') }}" class="btn btn-outline">Cancelar</a>
      </div>

    </form>
  </div>
</div>

@endsection