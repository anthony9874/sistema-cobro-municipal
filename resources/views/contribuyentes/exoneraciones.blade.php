@extends('layouts.app')

@section('titulo', 'Exoneraciones')
@section('subtitulo', $contribuyente->nombre)

@section('topbar_actions')
  <a href="{{ route('contribuyentes.show', $contribuyente->id) }}" class="btn btn-outline">
    ← Volver al contribuyente
  </a>
@endsection

@section('content')

{{-- REGISTRAR EXONERACIÓN --}}
@if(auth()->user()->isAdmin())
<div class="card">
  <div class="card-header">
    <span class="card-title">Registrar Exoneración</span>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('contribuyentes.exoneraciones.store', $contribuyente->id) }}">
      @csrf
      <div class="form-grid">

        <div class="form-group">
          <label class="form-label">Concepto exonerado *</label>
          <select name="concepto_id" class="form-input">
            <option value="">Seleccionar concepto...</option>
            @foreach($conceptos as $concepto)
              <option value="{{ $concepto->id }}">{{ $concepto->nombre }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">Fecha de inicio *</label>
          <input type="date" name="fecha_inicio" class="form-input" value="{{ now()->format('Y-m-d') }}">
        </div>

        <div class="form-group full">
          <label class="form-label">Motivo</label>
          <input type="text" name="motivo" class="form-input" placeholder="Ej: Institución educativa, iglesia, etc.">
        </div>

      </div>
      <div style="margin-top:20px">
        <button type="submit" class="btn btn-gold">Registrar Exoneración</button>
      </div>
    </form>
  </div>
</div>
@endif

{{-- HISTORIAL --}}
<div class="card">
  <div class="card-header">
    <span class="card-title">Exoneraciones Registradas</span>
  </div>
  <div class="card-body" style="padding:0">
    <table>
      <thead>
        <tr>
          <th>Concepto</th>
          <th>Desde</th>
          <th>Hasta</th>
          <th>Motivo</th>
          <th>Estado</th>
          @if(auth()->user()->isAdmin())
          <th>Acciones</th>
          @endif
        </tr>
      </thead>
      <tbody>
        @forelse($exoneraciones as $exo)
        <tr>
          <td style="color:var(--gold-light)">{{ $exo->concepto->nombre }}</td>
          <td>{{ $exo->fecha_inicio->format('d/m/Y') }}</td>
          <td>{{ $exo->fecha_fin ? $exo->fecha_fin->format('d/m/Y') : '—' }}</td>
          <td style="color:var(--text-soft)">{{ $exo->motivo ?? '—' }}</td>
          <td>
            @if($exo->estaActiva())
              <span class="badge badge-activo">Vigente</span>
            @else
              <span class="badge badge-inactivo">Terminada</span>
            @endif
          </td>
          @if(auth()->user()->isAdmin())
          <td>
            @if($exo->estaActiva())
            <form method="POST" action="{{ route('contribuyentes.exoneraciones.cerrar', [$contribuyente->id, $exo->id]) }}">
              @csrf
              @method('PUT')
              <button type="submit" class="btn btn-outline btn-sm">Terminar exoneración</button>
            </form>
            @endif
          </td>
          @endif
        </tr>
        @empty
        <tr>
          <td colspan="6" style="text-align:center;color:var(--text-dim);padding:24px">
            Sin exoneraciones registradas
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection