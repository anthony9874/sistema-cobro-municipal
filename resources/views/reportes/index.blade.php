@extends('layouts.app')

@section('titulo', 'Reportes')
@section('subtitulo', 'Cobranza y estadísticas')

@section('topbar_actions')
  <a href="{{ route('reportes.morosidad') }}" class="btn btn-outline">⚠️ Ver Morosidad</a>
@endsection

@section('content')

{{-- RESUMEN --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px">
  <div style="background:var(--navy-card);border:1px solid var(--border);border-radius:14px;padding:20px;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--gold),transparent)"></div>
    <div style="font-size:22px;margin-bottom:8px">💰</div>
    <div style="font-family:'Cinzel',serif;font-size:24px;font-weight:700;color:var(--white)">S/ {{ number_format($totalPeriodo, 2) }}</div>
    <div style="font-size:12px;color:var(--text-soft);margin-top:4px">Total recaudado en el período</div>
  </div>
  <div style="background:var(--navy-card);border:1px solid var(--border);border-radius:14px;padding:20px;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,#3a8aff,transparent)"></div>
    <div style="font-size:22px;margin-bottom:8px">🧾</div>
    <div style="font-family:'Cinzel',serif;font-size:24px;font-weight:700;color:var(--white)">{{ $totalRecibos }}</div>
    <div style="font-size:12px;color:var(--text-soft);margin-top:4px">Recibos emitidos</div>
  </div>
  <div style="background:var(--navy-card);border:1px solid var(--border);border-radius:14px;padding:20px;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--success),transparent)"></div>
    <div style="font-size:22px;margin-bottom:8px">📊</div>
    <div style="font-family:'Cinzel',serif;font-size:24px;font-weight:700;color:var(--white)">
      {{ $totalRecibos > 0 ? 'S/ ' . number_format($totalPeriodo / $totalRecibos, 2) : 'S/ 0.00' }}
    </div>
    <div style="font-size:12px;color:var(--text-soft);margin-top:4px">Promedio por recibo</div>
  </div>
</div>

{{-- FILTRO DE FECHAS --}}
<div class="card">
  <div class="card-body">
    <form method="GET" action="{{ route('reportes.index') }}">
      <div style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
        <div class="form-group">
          <label class="form-label">Desde</label>
          <input type="date" name="fecha_desde" class="form-input"
            value="{{ $fechaDesde }}" style="width:180px">
        </div>
        <div class="form-group">
          <label class="form-label">Hasta</label>
          <input type="date" name="fecha_hasta" class="form-input"
            value="{{ $fechaHasta }}" style="width:180px">
        </div>
        <div class="form-group" style="display:flex;gap:8px">
          <button type="submit" class="btn btn-gold">Filtrar</button>
          <a href="{{ route('reportes.index') }}" class="btn btn-outline">Este mes</a>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- COBRANZA POR DÍA --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

  <div class="card">
    <div class="card-header">
      <span class="card-title">Cobranza por Día</span>
    </div>
    <div class="card-body" style="padding:0">
      <table>
        <thead>
          <tr>
            <th>Fecha</th>
            <th style="text-align:center">Recibos</th>
            <th style="text-align:right">Total</th>
          </tr>
        </thead>
        <tbody>
          @forelse($cobranzaDiaria as $dia)
          <tr>
            <td style="color:var(--white);font-weight:600">
              {{ \Carbon\Carbon::parse($dia->fecha)->locale('es')->isoFormat('dddd D [de] MMMM') }}
            </td>
            <td style="text-align:center;color:var(--text-soft)">{{ $dia->cantidad }}</td>
            <td style="text-align:right;color:var(--gold);font-weight:700;font-family:'Cinzel',serif">
              S/ {{ number_format($dia->total, 2) }}
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="3" style="text-align:center;color:var(--text-dim);padding:32px">
              Sin cobros en el período seleccionado
            </td>
          </tr>
          @endforelse
        </tbody>
        @if($cobranzaDiaria->count() > 0)
        <tfoot>
          <tr style="border-top:2px solid var(--border)">
            <td style="padding:12px 16px;font-weight:700;color:var(--white)">TOTAL</td>
            <td style="text-align:center;font-weight:700;color:var(--white)">{{ $totalRecibos }}</td>
            <td style="text-align:right;font-family:'Cinzel',serif;font-size:16px;font-weight:700;color:var(--gold);padding:12px 16px">
              S/ {{ number_format($totalPeriodo, 2) }}
            </td>
          </tr>
        </tfoot>
        @endif
      </table>
    </div>
  </div>

  {{-- COBRANZA POR MES --}}
  <div class="card">
    <div class="card-header">
      <span class="card-title">Cobranza Mensual {{ now()->year }}</span>
    </div>
    <div class="card-body" style="padding:0">
      @php
        $meses = ['','Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
        $maxTotal = $cobranzaMensual->max('total') ?: 1;
      @endphp
      <table>
        <thead>
          <tr>
            <th>Mes</th>
            <th style="text-align:center">Recibos</th>
            <th style="text-align:right">Total</th>
          </tr>
        </thead>
        <tbody>
          @forelse($cobranzaMensual as $mes)
          <tr>
            <td>
              <div style="color:var(--white);font-weight:600;margin-bottom:4px">{{ $meses[$mes->mes] }}</div>
              <div style="background:var(--navy-soft);border-radius:4px;height:4px;overflow:hidden">
                <div style="height:100%;background:var(--gold);width:{{ ($mes->total / $maxTotal) * 100 }}%"></div>
              </div>
            </td>
            <td style="text-align:center;color:var(--text-soft)">{{ $mes->cantidad }}</td>
            <td style="text-align:right;color:var(--gold);font-weight:700;font-family:'Cinzel',serif">
              S/ {{ number_format($mes->total, 2) }}
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="3" style="text-align:center;color:var(--text-dim);padding:32px">
              Sin cobros registrados este año
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>

@endsection