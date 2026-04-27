@extends('layouts.app')

@section('titulo', 'Emitir Recibo')
@section('subtitulo', 'Paso 1 — Buscar contribuyente')

@section('content')

<div class="card">
  <div class="card-header">
    <span class="card-title">Buscar Contribuyente</span>
  </div>
  <div class="card-body">

    <form method="GET" action="{{ route('cobro.buscar') }}">
      <div style="display:flex;gap:12px;align-items:flex-end">
        <div class="form-group" style="flex:1">
          <label class="form-label">Nombre o código del contribuyente</label>
          <input
            type="text"
            name="q"
            class="form-input"
            placeholder="Ej: CANALES, GUTARRA, 00015..."
            value="{{ request('q') }}"
            autofocus
          >
        </div>
        <button type="submit" class="btn btn-gold" style="margin-bottom:0">
          🔍 Buscar
        </button>
      </div>
    </form>

  </div>
</div>

{{-- RESULTADOS --}}
@if(request()->filled('q'))
<div class="card">
  <div class="card-header">
    <span class="card-title">Resultados</span>
    <span style="font-size:12px;color:var(--text-dim)">{{ $contribuyentes->count() }} encontrados</span>
  </div>
  <div class="card-body" style="padding:0">
    @forelse($contribuyentes as $c)
    <div style="padding:16px 20px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border)">
      <div>
        <div style="font-size:14px;font-weight:700;color:var(--white)">{{ $c->nombre }}</div>
        <div style="font-size:12px;color:var(--text-soft);margin-top:3px">
          Cód: <span style="color:var(--gold)">{{ str_pad($c->codigo, 5, '0', STR_PAD_LEFT) }}</span>
          &nbsp;·&nbsp; {{ $c->direccion }} {{ $c->numero_direccion != '0' ? 'N° '.$c->numero_direccion : '' }}
          &nbsp;·&nbsp; <span style="color:var(--gold-light)">{{ $c->categoria->nombre }}</span>
        </div>
      </div>
      <a href="{{ route('cobro.deuda', $c->id) }}" class="btn btn-gold">
        Ver Deuda →
      </a>
    </div>
    @empty
    <div style="padding:32px;text-align:center;color:var(--text-dim)">
      No se encontraron contribuyentes activos con ese nombre o código
    </div>
    @endforelse
  </div>
</div>
@endif

@endsection