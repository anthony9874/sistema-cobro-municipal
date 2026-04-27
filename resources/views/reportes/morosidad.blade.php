@extends('layouts.app')

@section('titulo', 'Reporte de Morosidad')
@section('subtitulo', 'Contribuyentes con deuda pendiente')

@section('topbar_actions')
  <a href="{{ route('reportes.index') }}" class="btn btn-outline">← Volver a Reportes</a>
@endsection

@section('content')

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px">
  <div style="background:var(--navy-card);border:1px solid var(--border);border-radius:14px;padding:20px;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--danger),transparent)"></div>
    <div style="font-size:22px;margin-bottom:8px">⚠️</div>
    <div style="font-family:'Cinzel',serif;font-size:24px;font-weight:700;color:var(--danger)">{{ $totalMorosos }}</div>
    <div style="font-size:12px;color:var(--text-soft);margin-top:4px">Contribuyentes morosos</div>
  </div>
  <div style="background:var(--navy-card);border:1px solid var(--border);border-radius:14px;padding:20px;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--warning),transparent)"></div>
    <div style="font-size:22px;margin-bottom:8px">💸</div>
    <div style="font-family:'Cinzel',serif;font-size:24px;font-weight:700;color:var(--white)">S/ {{ number_format($totalDeudaGlobal, 2) }}</div>
    <div style="font-size:12px;color:var(--text-soft);margin-top:4px">Deuda total estimada</div>
  </div>
  <div style="background:var(--navy-card);border:1px solid var(--border);border-radius:14px;padding:20px;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,#9b59b6,transparent)"></div>
    <div style="font-size:22px;margin-bottom:8px">📊</div>
    <div style="font-family:'Cinzel',serif;font-size:24px;font-weight:700;color:var(--white)">
      S/ {{ $totalMorosos > 0 ? number_format($totalDeudaGlobal / $totalMorosos, 2) : '0.00' }}
    </div>
    <div style="font-size:12px;color:var(--text-soft);margin-top:4px">Deuda promedio por moroso</div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <span class="card-title">Lista de Morosos</span>
    <span style="font-size:12px;color:var(--text-dim)">Ordenado por mayor deuda</span>
  </div>
  <div class="card-body" style="padding:0">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Contribuyente</th>
            <th>Dirección</th>
            <th>Categoría</th>
            <th style="text-align:center">Meses</th>
            <th>Desde</th>
            <th style="text-align:right">Deuda estimada</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($morosos as $i => $m)
          <tr>
            <td style="color:var(--text-dim)">{{ $i + 1 }}</td>
            <td style="color:var(--white);font-weight:600">{{ $m['contribuyente']->nombre }}</td>
            <td style="color:var(--text-soft);font-size:12px">
              {{ $m['contribuyente']->direccion }}
              {{ $m['contribuyente']->numero_direccion != '0' ? 'N° '.$m['contribuyente']->numero_direccion : '' }}
            </td>
            <td style="color:var(--gold-light)">{{ $m['contribuyente']->categoria->nombre }}</td>
            <td style="text-align:center">
              <span style="font-family:'Cinzel',serif;font-size:18px;font-weight:700;color:{{ $m['meses'] >= 6 ? 'var(--danger)' : ($m['meses'] >= 3 ? 'var(--warning)' : 'var(--text-main)') }}">
                {{ $m['meses'] }}
              </span>
            </td>
            <td style="color:var(--text-soft);font-size:12px">{{ $m['desde'] }}</td>
            <td style="text-align:right;color:var(--gold);font-weight:700;font-family:'Cinzel',serif">
              S/ {{ number_format($m['total_deuda'], 2) }}
            </td>
            <td>
              <a href="{{ route('cobro.deuda', $m['contribuyente']->id) }}" class="btn btn-gold btn-sm">
                Cobrar
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" style="text-align:center;color:var(--success);padding:32px;font-size:14px">
              ✔ ¡Todos los contribuyentes están al día!
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection