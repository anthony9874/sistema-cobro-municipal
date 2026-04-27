@extends('layouts.app')

@section('titulo', 'Dashboard')
@section('subtitulo', 'Panel principal del sistema')

@section('topbar_actions')
  <a href="#" class="btn btn-gold">⚡ Cobrar Ahora</a>
@endsection

@section('content')

{{-- STATS --}}
<div style="font-size:10px;color:var(--text-dim);letter-spacing:3px;text-transform:uppercase;margin-bottom:16px;display:flex;align-items:center;gap:10px">
  Resumen del día
  <span style="flex:1;height:1px;background:var(--border);display:block"></span>
</div>

<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:16px;margin-bottom:32px">

  <div style="background:var(--navy-card);border:1px solid var(--border);border-radius:14px;padding:20px;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--gold),transparent)"></div>
    <div style="font-size:22px;margin-bottom:12px">💰</div>
    <div style="font-family:'Cinzel',serif;font-size:22px;font-weight:700;color:var(--white)">S/. 0.00</div>
    <div style="font-size:11px;color:var(--text-soft)">Cobrado hoy</div>
    <div style="font-size:10px;color:var(--text-dim);margin-top:6px">{{ now()->format('d/m/Y') }}</div>
  </div>

  <div style="background:var(--navy-card);border:1px solid var(--border);border-radius:14px;padding:20px;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,#3a8aff,transparent)"></div>
    <div style="font-size:22px;margin-bottom:12px">📅</div>
    <div style="font-family:'Cinzel',serif;font-size:22px;font-weight:700;color:var(--white)">S/. 0.00</div>
    <div style="font-size:11px;color:var(--text-soft)">Cobrado este mes</div>
    <div style="font-size:10px;color:var(--text-dim);margin-top:6px">{{ now()->locale('es')->isoFormat('MMMM YYYY') }}</div>
  </div>

  <div style="background:var(--navy-card);border:1px solid var(--border);border-radius:14px;padding:20px;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--success),transparent)"></div>
    <div style="font-size:22px;margin-bottom:12px">🧾</div>
    <div style="font-family:'Cinzel',serif;font-size:22px;font-weight:700;color:var(--white)">0</div>
    <div style="font-size:11px;color:var(--text-soft)">Recibos emitidos hoy</div>
    <div style="font-size:10px;color:var(--text-dim);margin-top:6px">Ninguno aún</div>
  </div>

  <div style="background:var(--navy-card);border:1px solid var(--border);border-radius:14px;padding:20px;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--danger),transparent)"></div>
    <div style="font-size:22px;margin-bottom:12px">⚠️</div>
    <div style="font-family:'Cinzel',serif;font-size:22px;font-weight:700;color:var(--white)">0</div>
    <div style="font-size:11px;color:var(--text-soft)">Morosos</div>
    <div style="font-size:10px;color:var(--text-dim);margin-top:6px">Con deuda pendiente</div>
  </div>

  <div style="background:var(--navy-card);border:1px solid var(--border);border-radius:14px;padding:20px;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,#9b59b6,transparent)"></div>
    <div style="font-size:22px;margin-bottom:12px">👥</div>
    <div style="font-family:'Cinzel',serif;font-size:22px;font-weight:700;color:var(--white)">
      {{ \App\Models\Contribuyente::where('estado','activo')->count() }}
    </div>
    <div style="font-size:11px;color:var(--text-soft)">Contribuyentes activos</div>
    <div style="font-size:10px;color:var(--text-dim);margin-top:6px">Total en padrón</div>
  </div>

</div>

{{-- ACCESOS RÁPIDOS --}}
<div style="font-size:10px;color:var(--text-dim);letter-spacing:3px;text-transform:uppercase;margin-bottom:16px;display:flex;align-items:center;gap:10px">
  Accesos rápidos
  <span style="flex:1;height:1px;background:var(--border);display:block"></span>
</div>

<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:14px;margin-bottom:32px">

  <a href="#" class="quick-card">
    <div class="quick-icon">💳</div>
    <div class="quick-label">Emitir Recibo</div>
  </a>

  <a href="#" class="quick-card">
    <div class="quick-icon">📋</div>
    <div class="quick-label">Historial Pagos</div>
  </a>

  <a href="{{ route('contribuyentes.index') }}" class="quick-card">
    <div class="quick-icon">👥</div>
    <div class="quick-label">Lista Contribuyentes</div>
  </a>

  <a href="{{ route('contribuyentes.create') }}" class="quick-card">
    <div class="quick-icon">✏️</div>
    <div class="quick-label">Nuevo Contribuyente</div>
  </a>

  <a href="#" class="quick-card">
    <div class="quick-icon">⚠️</div>
    <div class="quick-label">Ver Deudas</div>
  </a>

</div>

{{-- PANELES INFERIORES --}}
<div style="font-size:10px;color:var(--text-dim);letter-spacing:3px;text-transform:uppercase;margin-bottom:16px;display:flex;align-items:center;gap:10px">
  Actividad reciente
  <span style="flex:1;height:1px;background:var(--border);display:block"></span>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

  {{-- Últimos recibos --}}
  <div class="card">
    <div class="card-header">
      <span class="card-title">Últimos Recibos</span>
      <a href="#" class="btn btn-outline btn-sm">Ver todos</a>
    </div>
    <div style="padding:0">
      <table style="width:100%;border-collapse:collapse">
        <thead>
          <tr>
            <th style="padding:10px 16px;font-size:9px;color:var(--text-dim);letter-spacing:2px;text-transform:uppercase;text-align:left;border-bottom:1px solid var(--border)">N° Recibo</th>
            <th style="padding:10px 16px;font-size:9px;color:var(--text-dim);letter-spacing:2px;text-transform:uppercase;text-align:left;border-bottom:1px solid var(--border)">Contribuyente</th>
            <th style="padding:10px 16px;font-size:9px;color:var(--text-dim);letter-spacing:2px;text-transform:uppercase;text-align:left;border-bottom:1px solid var(--border)">Total</th>
            <th style="padding:10px 16px;font-size:9px;color:var(--text-dim);letter-spacing:2px;text-transform:uppercase;text-align:left;border-bottom:1px solid var(--border)">Estado</th>
          </tr>
        </thead>
        <tbody>
          @forelse(\App\Models\Recibo::with('contribuyente')->latest('fecha_emision')->take(5)->get() as $r)
          <tr>
            <td style="padding:11px 16px;font-size:12px;color:var(--gold);font-weight:600;border-bottom:1px solid #0f1e3855">{{ $r->numero_recibo }}</td>
            <td style="padding:11px 16px;font-size:12px;color:var(--text-main);border-bottom:1px solid #0f1e3855">{{ $r->contribuyente->nombre }}</td>
            <td style="padding:11px 16px;font-size:12px;color:var(--white);font-weight:600;border-bottom:1px solid #0f1e3855">S/ {{ number_format($r->total,2) }}</td>
            <td style="padding:11px 16px;border-bottom:1px solid #0f1e3855">
              <span class="badge badge-{{ $r->estado == 'pagado' ? 'activo' : 'inactivo' }}">{{ ucfirst($r->estado) }}</span>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="4" style="padding:24px;text-align:center;color:var(--text-dim);font-size:13px">
              Aún no hay recibos emitidos
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- Morosos --}}
  <div class="card">
    <div class="card-header">
      <span class="card-title">Contribuyentes Registrados</span>
      <a href="{{ route('contribuyentes.index') }}" class="btn btn-outline btn-sm">Ver todos</a>
    </div>
    <div style="padding:0">
      @forelse(\App\Models\Contribuyente::with('categoria')->where('estado','activo')->latest()->take(5)->get() as $c)
      <div style="padding:12px 20px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #0f1e3855">
        <div>
          <div style="font-size:12px;font-weight:600;color:var(--white)">{{ $c->nombre }}</div>
          <div style="font-size:10px;color:var(--text-soft);margin-top:1px">{{ $c->direccion }} — {{ $c->categoria->nombre }}</div>
        </div>
        <a href="{{ route('contribuyentes.show', $c->id) }}" class="btn btn-outline btn-sm">Ver</a>
      </div>
      @empty
      <div style="padding:24px;text-align:center;color:var(--text-dim);font-size:13px">
        Aún no hay contribuyentes registrados
      </div>
      @endforelse
    </div>
  </div>

</div>

@endsection

@push('styles')
<style>
  .quick-card {
    background: var(--navy-card);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 20px 16px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    transition: all 0.2s;
  }
  .quick-card:hover {
    border-color: var(--gold);
    background: #c9a84c08;
    transform: translateY(-2px);
  }
  .quick-icon {
    width: 46px; height: 46px;
    background: #1a3258;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    transition: background 0.2s;
  }
  .quick-card:hover .quick-icon { background: linear-gradient(135deg,#b8872e,#e8c97a); }
  .quick-label { font-size: 11px; font-weight: 600; color: var(--text-soft); line-height: 1.4; }
  .quick-card:hover .quick-label { color: var(--gold-light); }
</style>
@endpush