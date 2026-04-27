@extends('layouts.app')

@section('titulo', 'Deuda del Contribuyente')
@section('subtitulo', 'Paso 2 — Seleccionar meses a pagar')

@section('topbar_actions')
  <a href="{{ route('cobro.buscar') }}" class="btn btn-outline">← Volver a búsqueda</a>
@endsection

@section('content')

{{-- DATOS DEL CONTRIBUYENTE --}}
<div class="card">
  <div class="card-header">
    <span class="card-title">{{ $contribuyente->nombre }}</span>
    <span class="badge badge-activo">Activo</span>
  </div>
  <div class="card-body">
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px">
      <div>
        <div style="font-size:10px;color:var(--text-dim);letter-spacing:1px;text-transform:uppercase">Código</div>
        <div style="font-size:16px;font-weight:700;color:var(--gold);margin-top:4px">{{ str_pad($contribuyente->codigo, 5, '0', STR_PAD_LEFT) }}</div>
      </div>
      <div>
        <div style="font-size:10px;color:var(--text-dim);letter-spacing:1px;text-transform:uppercase">Dirección</div>
        <div style="font-size:14px;color:var(--white);margin-top:4px">{{ $contribuyente->direccion }} {{ $contribuyente->numero_direccion != '0' ? 'N° '.$contribuyente->numero_direccion : '' }}</div>
      </div>
      <div>
        <div style="font-size:10px;color:var(--text-dim);letter-spacing:1px;text-transform:uppercase">Categoría</div>
        <div style="font-size:14px;color:var(--gold-light);margin-top:4px">{{ $contribuyente->categoria->nombre }}</div>
      </div>
      <div>
        <div style="font-size:10px;color:var(--text-dim);letter-spacing:1px;text-transform:uppercase">Meses de deuda</div>
        <div style="font-size:24px;font-weight:700;color:{{ count($mesesDeuda) > 0 ? 'var(--danger)' : 'var(--success)' }};margin-top:4px">
          {{ count($mesesDeuda) }}
        </div>
      </div>
    </div>
  </div>
</div>

@if(count($mesesDeuda) === 0)
  <div class="alert alert-success">
    ✔ Este contribuyente está al día. No tiene deuda pendiente.
  </div>
@else

<form method="POST" action="{{ route('cobro.generar', $contribuyente->id) }}" id="formCobro">
  @csrf

  <div style="display:grid;grid-template-columns:1fr 380px;gap:20px;align-items:start">

    {{-- LISTA DE MESES --}}
    <div class="card">
      <div class="card-header">
        <span class="card-title">Meses Pendientes de Pago</span>
        <div style="display:flex;gap:8px">
          <button type="button" class="btn btn-outline btn-sm" onclick="seleccionarTodos()">Todos</button>
          <button type="button" class="btn btn-outline btn-sm" onclick="deseleccionarTodos()">Ninguno</button>
        </div>
      </div>
      <div class="card-body" style="padding:0">
        @foreach($mesesDeuda as $index => $mes)
        <div class="mes-item" id="mes-{{ $index }}" onclick="toggleMes({{ $index }})"
          style="padding:14px 20px;display:flex;align-items:center;gap:16px;border-bottom:1px solid var(--border);cursor:pointer;transition:background 0.2s">

          <input
            type="checkbox"
            name="meses_seleccionados[]"
            value="{{ $mes['periodo_id'] }}"
            id="check-{{ $index }}"
            data-index="{{ $index }}"
            data-subtotal="{{ $mes['subtotal'] }}"
            onchange="actualizarTotal()"
            style="width:18px;height:18px;accent-color:var(--gold);cursor:pointer"
          >

          <div style="flex:1">
            <div style="font-weight:700;color:var(--white);font-size:14px">{{ $mes['nombre'] }}</div>
            <div style="font-size:11px;color:var(--text-soft);margin-top:3px">
              {{ $mes['categoria']->nombre }}
              @foreach($mes['conceptos'] as $c)
                · {{ $c['concepto']->nombre }}: S/ {{ number_format($c['precio'], 2) }}
              @endforeach
            </div>
          </div>

          <div style="font-family:'Cinzel',serif;font-size:16px;font-weight:700;color:var(--gold)">
            S/ {{ number_format($mes['subtotal'], 2) }}
          </div>
        </div>
        @endforeach
      </div>
    </div>

    {{-- PANEL DE PAGO --}}
    <div style="position:sticky;top:80px">
      <div class="card">
        <div class="card-header">
          <span class="card-title">Resumen de Pago</span>
        </div>
        <div class="card-body">

          <div style="margin-bottom:20px">
            <div style="display:flex;justify-content:space-between;margin-bottom:10px">
              <span style="color:var(--text-soft);font-size:13px">Meses seleccionados</span>
              <span style="color:var(--white);font-weight:700" id="countMeses">0</span>
            </div>
            <div style="display:flex;justify-content:space-between;margin-bottom:10px">
              <span style="color:var(--text-soft);font-size:13px">Subtotal</span>
              <span style="color:var(--white);font-weight:700" id="subtotalDisplay">S/ 0.00</span>
            </div>

            @if(auth()->user()->isAdmin())
            <div style="margin-bottom:10px">
              <label class="form-label" style="font-size:10px">Mora e Intereses (S/)</label>
              <input
                type="number"
                name="mora_intereses"
                id="mora_intereses"
                class="form-input"
                value="0"
                min="0"
                step="0.01"
                onchange="actualizarTotal()"
                style="margin-top:6px"
              >
            </div>
            @endif

            <div style="border-top:1px solid var(--border);padding-top:14px;margin-top:14px;display:flex;justify-content:space-between">
              <span style="color:var(--gold-light);font-family:'Cinzel',serif;font-size:14px">TOTAL</span>
              <span style="color:var(--gold);font-family:'Cinzel',serif;font-size:22px;font-weight:700" id="totalDisplay">S/ 0.00</span>
            </div>
          </div>

  
          <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;padding:16px;font-size:14px" id="btnGenerar" disabled>
            💳 Generar Recibo
          </button>

          <div id="alertaMeses" style="margin-top:12px;font-size:11px;color:var(--danger);text-align:center;display:none">
            Debes seleccionar desde el mes más antiguo
          </div>

        </div>
      </div>
    </div>

  </div>
</form>

@endif

@endsection

@push('scripts')
<script>
  let subtotales = @json(array_column($mesesDeuda, 'subtotal'));

  function toggleMes(index) {
    let checkbox = document.getElementById('check-' + index);
    checkbox.checked = !checkbox.checked;
    actualizarTotal();
  }

  function seleccionarTodos() {
    document.querySelectorAll('[id^="check-"]').forEach(cb => cb.checked = true);
    actualizarTotal();
  }

  function deseleccionarTodos() {
    document.querySelectorAll('[id^="check-"]').forEach(cb => cb.checked = false);
    actualizarTotal();
  }

  function actualizarTotal() {
    let checkboxes  = document.querySelectorAll('[id^="check-"]');
    let seleccionados = [];

    checkboxes.forEach((cb, i) => {
      if (cb.checked) seleccionados.push(i);
    });

    // Validar que sean consecutivos desde el primero
    let valido = true;
    if (seleccionados.length > 0) {
      let minIndex = Math.min(...seleccionados);
      for (let i = minIndex; i <= Math.max(...seleccionados); i++) {
        if (!seleccionados.includes(i)) {
          valido = false;
          break;
        }
      }
      // Siempre deben empezar desde el índice 0 (mes más antiguo)
      if (minIndex !== 0) valido = false;
    }

    let subtotal = 0;
    seleccionados.forEach(i => subtotal += subtotales[i]);

    let mora = parseFloat(document.getElementById('mora_intereses')?.value || 0);
    let total = subtotal + mora;

    document.getElementById('countMeses').textContent    = seleccionados.length;
    document.getElementById('subtotalDisplay').textContent = 'S/ ' + subtotal.toFixed(2);
    document.getElementById('totalDisplay').textContent  = 'S/ ' + total.toFixed(2);

    let btnGenerar   = document.getElementById('btnGenerar');
    let alertaMeses  = document.getElementById('alertaMeses');

    if (seleccionados.length > 0 && valido) {
      btnGenerar.disabled = false;
      alertaMeses.style.display = 'none';
      // Highlight seleccionados
      checkboxes.forEach((cb, i) => {
        let item = document.getElementById('mes-' + i);
        item.style.background = cb.checked ? '#c9a84c10' : '';
        item.style.borderLeft = cb.checked ? '3px solid var(--gold)' : '';
      });
    } else {
      btnGenerar.disabled = true;
      if (seleccionados.length > 0 && !valido) {
        alertaMeses.style.display = 'block';
      } else {
        alertaMeses.style.display = 'none';
      }
    }
  }
</script>
@endpush