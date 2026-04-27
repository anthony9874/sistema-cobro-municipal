@extends('layouts.app')

@section('titulo', 'Cortes de Servicio')
@section('subtitulo', $contribuyente->nombre)

@section('topbar_actions')
  <a href="{{ route('contribuyentes.show', $contribuyente->id) }}" class="btn btn-outline">
    ← Volver al contribuyente
  </a>
@endsection

@section('content')

{{-- REGISTRAR NUEVO CORTE --}}
@if(auth()->user()->isAdmin())
<div class="card">
  <div class="card-header">
    <span class="card-title">Registrar Corte de Servicio</span>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('contribuyentes.cortes.store', $contribuyente->id) }}">
      @csrf
      <div class="form-grid">

        <div class="form-group">
          <label class="form-label">Tipo de corte *</label>
          <select name="tipo" class="form-input">
            <option value="temporal">Temporal (se fue, regresará)</option>
            <option value="deuda">Por deuda</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">Fecha de inicio *</label>
          <input type="date" name="fecha_inicio" class="form-input" value="{{ now()->format('Y-m-d') }}">
        </div>

        <div class="form-group full">
          <label class="form-label">Motivo</label>
          <input type="text" name="motivo" class="form-input" placeholder="Descripción del motivo del corte">
        </div>

      </div>
      <div style="margin-top:20px">
        <button type="submit" class="btn btn-gold">Registrar Corte</button>
      </div>
    </form>
  </div>
</div>
@endif

{{-- HISTORIAL DE CORTES --}}
<div class="card">
  <div class="card-header">
    <span class="card-title">Historial de Cortes</span>
  </div>
  <div class="card-body" style="padding:0">
    <table>
      <thead>
        <tr>
          <th>Tipo</th>
          <th>Fecha inicio</th>
          <th>Fecha fin</th>
          <th>Motivo</th>
          <th>Estado</th>
          @if(auth()->user()->isAdmin())
          <th>Acciones</th>
          @endif
        </tr>
      </thead>
      <tbody>
        @forelse($cortes as $corte)
        <tr>
          <td>
            @if($corte->tipo == 'temporal')
              <span class="badge" style="background:#f39c1222;color:#f39c12;border:1px solid #f39c1233">Temporal</span>
            @else
              <span class="badge badge-inactivo">Por deuda</span>
            @endif
          </td>
          <td>{{ $corte->fecha_inicio->format('d/m/Y') }}</td>
          <td>{{ $corte->fecha_fin ? $corte->fecha_fin->format('d/m/Y') : '—' }}</td>
          <td style="color:var(--text-soft)">{{ $corte->motivo ?? '—' }}</td>
          <td>
            @if($corte->estaActivo())
              <span class="badge badge-inactivo">Activo</span>
            @else
              <span class="badge badge-activo">Cerrado</span>
            @endif
          </td>
          @if(auth()->user()->isAdmin())
          <td>
            @if($corte->estaActivo())
            <form method="POST" action="{{ route('contribuyentes.cortes.cerrar', [$contribuyente->id, $corte->id]) }}">
              @csrf
              @method('PUT')
              <button type="submit" class="btn btn-outline btn-sm">Reactivar servicio</button>
            </form>
            @endif
          </td>
          @endif
        </tr>
        @empty
        <tr>
          <td colspan="6" style="text-align:center;color:var(--text-dim);padding:24px">
            Sin cortes registrados
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection