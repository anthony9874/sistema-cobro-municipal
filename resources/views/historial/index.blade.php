@extends('layouts.app')

@section('titulo', 'Historial de Pagos')
@section('subtitulo', 'Todos los recibos emitidos')

@section('content')

{{-- RESUMEN --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px">
  <div style="background:var(--navy-card);border:1px solid var(--border);border-radius:14px;padding:20px;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--gold),transparent)"></div>
    <div style="font-size:22px;margin-bottom:8px">💰</div>
    <div style="font-family:'Cinzel',serif;font-size:24px;font-weight:700;color:var(--white)">S/ {{ number_format($totalHoy, 2) }}</div>
    <div style="font-size:12px;color:var(--text-soft);margin-top:4px">Cobrado hoy</div>
  </div>
  <div style="background:var(--navy-card);border:1px solid var(--border);border-radius:14px;padding:20px;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,#3a8aff,transparent)"></div>
    <div style="font-size:22px;margin-bottom:8px">📅</div>
    <div style="font-family:'Cinzel',serif;font-size:24px;font-weight:700;color:var(--white)">S/ {{ number_format($totalMes, 2) }}</div>
    <div style="font-size:12px;color:var(--text-soft);margin-top:4px">Cobrado este mes</div>
  </div>
  <div style="background:var(--navy-card);border:1px solid var(--border);border-radius:14px;padding:20px;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--success),transparent)"></div>
    <div style="font-size:22px;margin-bottom:8px">🧾</div>
    <div style="font-family:'Cinzel',serif;font-size:24px;font-weight:700;color:var(--white)">{{ $recibos->total() }}</div>
    <div style="font-size:12px;color:var(--text-soft);margin-top:4px">Total de recibos</div>
  </div>
</div>

{{-- FILTROS --}}
<div class="card">
  <div class="card-body">
    <form method="GET" action="{{ route('historial.index') }}">
      <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">

        <div class="form-group" style="flex:1;min-width:200px">
          <label class="form-label">Buscar</label>
          <input type="text" name="buscar" class="form-input"
            placeholder="N° recibo o nombre..."
            value="{{ request('buscar') }}">
        </div>

        <div class="form-group">
          <label class="form-label">Estado</label>
          <select name="estado" class="form-input" style="width:140px">
            <option value="">Todos</option>
            <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="pagado"    {{ request('estado') == 'pagado'    ? 'selected' : '' }}>Pagado</option>
            <option value="anulado"   {{ request('estado') == 'anulado'   ? 'selected' : '' }}>Anulado</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">Desde</label>
          <input type="date" name="fecha_desde" class="form-input"
            value="{{ request('fecha_desde') }}" style="width:160px">
        </div>

        <div class="form-group">
          <label class="form-label">Hasta</label>
          <input type="date" name="fecha_hasta" class="form-input"
            value="{{ request('fecha_hasta') }}" style="width:160px">
        </div>

        <div class="form-group">
          <button type="submit" class="btn btn-gold">Filtrar</button>
          <a href="{{ route('historial.index') }}" class="btn btn-outline" style="margin-left:8px">Limpiar</a>
        </div>

      </div>
    </form>
  </div>
</div>

{{-- TABLA --}}
<div class="card">
  <div class="card-header">
    <span class="card-title">Recibos Emitidos</span>
    <span style="font-size:12px;color:var(--text-dim)">{{ $recibos->total() }} registros</span>
  </div>
  <div class="card-body" style="padding:0">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>N° Recibo</th>
            <th>Contribuyente</th>
            <th>Período</th>
            <th>Meses</th>
            <th>Total</th>
            <th>Fecha</th>
            <th>Operador</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recibos as $recibo)
          <tr>
            <td style="color:var(--gold);font-weight:700">{{ $recibo->numero_recibo }}</td>
            <td style="color:var(--white);font-weight:600">{{ $recibo->contribuyente->nombre }}</td>
            <td style="color:var(--text-soft);font-size:12px">
              @if($recibo->periodo_desde === $recibo->periodo_hasta)
                {{ $recibo->periodo_desde }}
              @else
                {{ $recibo->periodo_desde }}<br>→ {{ $recibo->periodo_hasta }}
              @endif
            </td>
            <td style="text-align:center">{{ $recibo->meses_pagados }}</td>
            <td style="color:var(--white);font-weight:700">S/ {{ number_format($recibo->total, 2) }}</td>
            <td style="color:var(--text-soft);font-size:12px">
              {{ \Carbon\Carbon::parse($recibo->fecha_emision)->format('d/m/Y') }}<br>
              {{ \Carbon\Carbon::parse($recibo->fecha_emision)->format('H:i') }}
            </td>
            <td style="color:var(--text-soft);font-size:12px">{{ $recibo->usuario->nombre }}</td>
           <td>
              @if($recibo->estado === 'pendiente')
                <span class="badge" style="background:#c9a84c;color:#0a1628;padding:4px 10px;border-radius:4px;font-size:11px">
                  Pendiente
                </span>
              @elseif($recibo->estado === 'pagado')
                <span class="badge badge-activo">Pagado</span>
              @else
                <span class="badge badge-inactivo">Anulado</span>
              @endif
            </td>
            <td>
              <div style="display:flex;gap:6px;flex-wrap:wrap">
                <a href="{{ route('historial.show', $recibo->id) }}" class="btn btn-outline btn-sm">Ver</a>

                @if($recibo->estado === 'pendiente')
                <button onclick="abrirConfirmar({{ $recibo->id }}, '{{ $recibo->numero_recibo }}')"
                  style="background:transparent;border:1px solid #2ecc71;color:#2ecc71;
                         border-radius:4px;padding:3px 10px;font-size:12px;cursor:pointer">
                  ✔ Confirmar
                </button>
                @endif

                @if($recibo->estado === 'pagado' && auth()->user()->isAdmin())
                <button onclick="abrirAnular({{ $recibo->id }}, '{{ $recibo->numero_recibo }}')"
                  class="btn btn-danger btn-sm">Anular</button>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" style="text-align:center;color:var(--text-dim);padding:32px">
              No hay recibos registrados
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- PAGINACIÓN --}}
    @if($recibos->hasPages())
    <div class="pagination" style="padding:16px">
      @if($recibos->onFirstPage())
        <span>«</span>
      @else
        <a href="{{ $recibos->previousPageUrl() }}">«</a>
      @endif
      @foreach($recibos->getUrlRange(1, $recibos->lastPage()) as $page => $url)
        @if($page == $recibos->currentPage())
          <span class="active">{{ $page }}</span>
        @else
          <a href="{{ $url }}">{{ $page }}</a>
        @endif
      @endforeach
      @if($recibos->hasMorePages())
        <a href="{{ $recibos->nextPageUrl() }}">»</a>
      @else
        <span>»</span>
      @endif
    </div>
    @endif

  </div>
</div>

{{-- MODAL ANULACIÓN --}}
<div id="modalAnular" style="display:none;position:fixed;inset:0;background:#00000080;z-index:1000;align-items:center;justify-content:center">
  <div style="background:var(--navy-mid);border:1px solid var(--border);border-radius:16px;padding:32px;width:100%;max-width:480px;margin:20px">
    <div style="font-family:'Cinzel',serif;font-size:14px;color:var(--gold-light);margin-bottom:8px">Anular Recibo</div>
    <div id="modalNumero" style="font-size:13px;color:var(--text-soft);margin-bottom:20px"></div>

    <form id="formAnular" method="POST">
      @csrf
      <div class="form-group">
        <label class="form-label">Motivo de anulación *</label>
        <textarea name="motivo_anulacion" class="form-input" rows="3"
          placeholder="Describe el motivo de la anulación (mínimo 10 caracteres)..."
          style="resize:vertical"></textarea>
      </div>
      <div style="display:flex;gap:12px;margin-top:20px">
        <button type="submit" class="btn btn-danger" style="flex:1;justify-content:center">Confirmar Anulación</button>
        <button type="button" onclick="cerrarAnular()" class="btn btn-outline">Cancelar</button>
      </div>
    </form>
  </div>
</div>

@endsection

{{-- MODAL CONFIRMAR PAGO --}}
<div id="modalConfirmar" style="display:none;position:fixed;inset:0;background:#00000080;z-index:1000;align-items:center;justify-content:center">
  <div style="background:var(--navy-mid);border:1px solid #c9a84c;border-radius:16px;padding:32px;width:100%;max-width:440px;margin:20px">
    <div style="font-family:'Cinzel',serif;font-size:14px;color:var(--gold-light);margin-bottom:8px">Confirmar Pago</div>
    <div id="modalConfirmarNumero" style="font-size:13px;color:var(--text-soft);margin-bottom:20px"></div>

    <form id="formConfirmar" method="POST">
      @csrf
      <div class="form-group">
        <label class="form-label">N° Recibo de Caja *</label>
        <input type="text"
               name="nro_recibo_caja"
               id="inputNroCaja"
               class="form-input"
               placeholder="Ej: C-2026-003421"
               required>
      </div>
      <div style="display:flex;gap:12px;margin-top:20px">
        <button type="submit" class="btn btn-gold" style="flex:1;justify-content:center">✔ Confirmar Pago</button>
        <button type="button" onclick="cerrarConfirmar()" class="btn btn-outline">Cancelar</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function abrirConfirmar(id, numero) {
  document.getElementById('modalConfirmar').style.display = 'flex';
  document.getElementById('modalConfirmarNumero').textContent = 'Recibo: ' + numero;
  document.getElementById('formConfirmar').action = '/historial/' + id + '/confirmar';
  document.getElementById('inputNroCaja').value = '';
}
function cerrarConfirmar() {
  document.getElementById('modalConfirmar').style.display = 'none';
}

function abrirAnular(id, numero) {
  document.getElementById('modalAnular').style.display = 'flex';
  document.getElementById('modalNumero').textContent = 'Recibo: ' + numero;
  document.getElementById('formAnular').action = '/historial/' + id + '/anular';
}

function cerrarAnular() {
  document.getElementById('modalAnular').style.display = 'none';
}
</script>
@endpush