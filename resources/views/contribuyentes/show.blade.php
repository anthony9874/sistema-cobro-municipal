@extends('layouts.app')

@section('titulo', $contribuyente->nombre)
@section('subtitulo', 'Detalle del contribuyente')

@section('topbar_actions')
 <div style="display:flex; gap:10px">
    <a href="{{ route('contribuyentes.edit', $contribuyente->id) }}" class="btn btn-gold">Editar</a>
    <a href="{{ route('contribuyentes.cortes', $contribuyente->id) }}" class="btn btn-outline">✂ Cortes</a>
    <a href="{{ route('contribuyentes.exoneraciones', $contribuyente->id) }}" class="btn btn-outline">★ Exoneraciones</a>
    @if(auth()->user()->isAdmin())
    <form method="POST" action="{{ route('contribuyentes.destroy', $contribuyente->id) }}"
      onsubmit="return confirm('¿Seguro que deseas eliminar este contribuyente?')">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn btn-danger">Eliminar</button>
    </form>
    @endif
    <a href="{{ route('contribuyentes.index') }}" class="btn btn-outline">← Volver</a>
  </div>
@endsection

@section('content')

<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px">

  {{-- DATOS PRINCIPALES --}}
  <div class="card">
    <div class="card-header">
      <span class="card-title">Datos del Predio</span>
      <span class="badge badge-{{ $contribuyente->estado }}">{{ ucfirst($contribuyente->estado) }}</span>
    </div>
    <div class="card-body">
      <table style="width:100%">
        <tr>
          <td style="color:var(--text-dim); font-size:12px; padding:8px 0; width:40%">Código</td>
          <td style="color:var(--gold); font-weight:700">{{ str_pad($contribuyente->codigo, 5, '0', STR_PAD_LEFT) }}</td>
        </tr>
        <tr>
          <td style="color:var(--text-dim); font-size:12px; padding:8px 0">Nombre</td>
          <td style="color:var(--white); font-weight:600">{{ $contribuyente->nombre }}</td>
        </tr>
        <tr>
          <td style="color:var(--text-dim); font-size:12px; padding:8px 0">Dirección</td>
          <td>{{ $contribuyente->direccion }} {{ $contribuyente->numero_direccion != '0' ? 'N° '.$contribuyente->numero_direccion : '' }}</td>
        </tr>
        <tr>
          <td style="color:var(--text-dim); font-size:12px; padding:8px 0">Categoría actual</td>
          <td style="color:var(--gold-light)">{{ $contribuyente->categoria->nombre }}</td>
        </tr>
        <tr>
          <td style="color:var(--text-dim); font-size:12px; padding:8px 0">Teléfono</td>
          <td>{{ $contribuyente->telefono ?? '—' }}</td>
        </tr>
        <tr>
          <td style="color:var(--text-dim); font-size:12px; padding:8px 0">DNI</td>
          <td>{{ $contribuyente->dni ?? '—' }}</td>
        </tr>
        <tr>
          <td style="color:var(--text-dim); font-size:12px; padding:8px 0">Inicio de cobro</td>
          <td>{{ $contribuyente->fecha_inicio_cobro->format('d/m/Y') }}</td>
        </tr>
      </table>
    </div>
  </div>

  {{-- HISTORIAL DE CATEGORÍAS --}}
  <div class="card">
    <div class="card-header">
      <span class="card-title">Historial de Categorías</span>
    </div>
    <div class="card-body" style="padding:0">
      <table style="width:100%">
        <thead>
          <tr>
            <th>Categoría</th>
            <th>Desde</th>
            <th>Hasta</th>
          </tr>
        </thead>
        <tbody>
          @foreach($contribuyente->historialCategorias as $h)
          <tr>
            <td style="color:var(--gold-light)">{{ $h->categoria->nombre }}</td>
            <td>{{ $h->fecha_inicio->format('d/m/Y') }}</td>
            <td>{{ $h->fecha_fin ? $h->fecha_fin->format('d/m/Y') : '—' }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

</div>

{{-- ÚLTIMOS RECIBOS --}}
<div class="card" style="margin-top:20px">
  <div class="card-header">
    <span class="card-title">Últimos Recibos</span>
    <a href="#" class="btn btn-gold btn-sm">💳 Generar Recibo</a>
  </div>
  <div class="card-body" style="padding:0">
    <table>
      <thead>
        <tr>
          <th>N° Recibo</th>
          <th>Período</th>
          <th>Meses</th>
          <th>Total</th>
          <th>Fecha</th>
          <th>Estado</th>
        </tr>
      </thead>
      <tbody>
        @forelse($contribuyente->recibos->sortByDesc('fecha_emision')->take(10) as $r)
        <tr>
          <td style="color:var(--gold); font-weight:600">{{ $r->numero_recibo }}</td>
          <td>{{ $r->periodo_desde }} — {{ $r->periodo_hasta }}</td>
          <td style="text-align:center">{{ $r->meses_pagados }}</td>
          <td style="color:var(--white); font-weight:600">S/ {{ number_format($r->total, 2) }}</td>
          <td>{{ \Carbon\Carbon::parse($r->fecha_emision)->format('d/m/Y') }}</td>
          <td>
            <span class="badge badge-{{ $r->estado == 'pagado' ? 'activo' : 'inactivo' }}">
              {{ ucfirst($r->estado) }}
            </span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" style="text-align:center; color:var(--text-dim); padding:24px">
            Sin recibos registrados
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection