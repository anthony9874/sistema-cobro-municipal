@extends('layouts.app')

@section('titulo', 'Períodos')
@section('subtitulo', 'Gestión de períodos de cobro')

@section('topbar_actions')
  @if(auth()->user()->isAdmin())
  <a href="{{ route('periodos.create') }}" class="btn btn-gold">+ Nuevo Período</a>
  @endif
@endsection

@section('content')

{{-- GENERAR MASIVO --}}
@if(auth()->user()->isAdmin())
<div class="card">
  <div class="card-header">
    <span class="card-title">Generar Períodos en Bloque</span>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('periodos.masivo') }}">
      @csrf
      <div style="display:flex;gap:16px;align-items:flex-end;flex-wrap:wrap">

        <div class="form-group">
          <label class="form-label">Año</label>
          <input type="number" name="anio" class="form-input"
            value="{{ now()->year }}" min="2000" max="2100" style="width:100px">
        </div>

        <div class="form-group">
          <label class="form-label">Desde mes</label>
          <select name="mes_desde" class="form-input" style="width:140px">
            @foreach(['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'] as $i => $m)
              <option value="{{ $i+1 }}" {{ now()->month == $i+1 ? 'selected' : '' }}>{{ $m }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">Hasta mes</label>
          <select name="mes_hasta" class="form-input" style="width:140px">
            @foreach(['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'] as $i => $m)
              <option value="{{ $i+1 }}" {{ 12 == $i+1 ? 'selected' : '' }}>{{ $m }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <button type="submit" class="btn btn-gold">Generar</button>
        </div>

      </div>
    </form>
  </div>
</div>
@endif

{{-- LISTA DE PERÍODOS --}}
<div class="card">
  <div class="card-header">
    <span class="card-title">Lista de Períodos</span>
    <span style="font-size:12px;color:var(--text-dim)">{{ $periodos->total() }} períodos</span>
  </div>
  <div class="card-body" style="padding:0">
    <table>
      <thead>
        <tr>
          <th>Período</th>
          <th>Fecha inicio</th>
          <th>Fecha fin</th>
          <th>Estado</th>
          @if(auth()->user()->isAdmin())
          <th>Acciones</th>
          @endif
        </tr>
      </thead>
      <tbody>
        @forelse($periodos as $periodo)
        <tr>
          <td style="font-weight:600;color:var(--white)">{{ $periodo->nombre }}</td>
          <td style="color:var(--text-soft)">{{ $periodo->fecha_inicio->format('d/m/Y') }}</td>
          <td style="color:var(--text-soft)">{{ $periodo->fecha_fin->format('d/m/Y') }}</td>
          <td>
            @if($periodo->estado == 'abierto')
              <span class="badge badge-activo">Abierto</span>
            @else
              <span class="badge badge-inactivo">Cerrado</span>
            @endif
          </td>
          @if(auth()->user()->isAdmin())
          <td>
            @if($periodo->estado == 'abierto')
              <form method="POST" action="{{ route('periodos.cerrar', $periodo->id) }}" style="display:inline">
                @csrf @method('PUT')
                <button type="submit" class="btn btn-outline btn-sm"
                  onclick="return confirm('¿Cerrar el período {{ $periodo->nombre }}?')">
                  Cerrar
                </button>
              </form>
            @else
              <form method="POST" action="{{ route('periodos.abrir', $periodo->id) }}" style="display:inline">
                @csrf @method('PUT')
                <button type="submit" class="btn btn-outline btn-sm">Reabrir</button>
              </form>
            @endif
          </td>
          @endif
        </tr>
        @empty
        <tr>
          <td colspan="5" style="text-align:center;color:var(--text-dim);padding:32px">
            No hay períodos creados aún
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- PAGINACIÓN --}}
@if($periodos->hasPages())
<div class="pagination">
  @if($periodos->onFirstPage())
    <span>«</span>
  @else
    <a href="{{ $periodos->previousPageUrl() }}">«</a>
  @endif
  @foreach($periodos->getUrlRange(1, $periodos->lastPage()) as $page => $url)
    @if($page == $periodos->currentPage())
      <span class="active">{{ $page }}</span>
    @else
      <a href="{{ $url }}">{{ $page }}</a>
    @endif
  @endforeach
  @if($periodos->hasMorePages())
    <a href="{{ $periodos->nextPageUrl() }}">»</a>
  @else
    <span>»</span>
  @endif
</div>
@endif

@endsection