@extends('layouts.app')

@section('titulo', 'Recibo ' . $recibo->numero_recibo)
@section('subtitulo', 'Paso 3 — Recibo generado')

@section('topbar_actions')
  <div style="display:flex;gap:10px">
    <button onclick="window.print()" class="btn btn-gold">🖨️ Imprimir A4</button>
    <button onclick="imprimirTermico()" class="btn btn-outline">🖨️ Imprimir Ticket</button>
    <a href="{{ route('cobro.buscar') }}" class="btn btn-outline">← Nuevo Cobro</a>
  </div>
@endsection

@section('content')

{{-- ALERTA ÉXITO --}}
@if(session('success'))
<div class="alert alert-success">✔ {{ session('success') }}</div>
@endif

{{-- VISTA PREVIA DEL RECIBO --}}
<div style="max-width:700px;margin:0 auto">
  <div id="recibo-a4" class="card" style="padding:0">
    <div style="padding:30px 36px">

      {{-- CABECERA --}}
      <div style="text-align:center;margin-bottom:20px;border-bottom:2px solid var(--border);padding-bottom:20px">
        <div style="font-family:'Cinzel',serif;font-size:15px;font-weight:700;color:var(--gold-light);letter-spacing:1px">
          {{ strtoupper($config['nombre_municipalidad']) }}
        </div>
        <div style="font-size:12px;color:var(--text-soft);margin-top:4px">R.U.C. {{ $config['ruc'] }}</div>
        <div style="font-size:13px;font-weight:700;color:var(--gold);margin-top:8px;letter-spacing:1px">
          AGUA POTABLE Y ARBITRIOS MUNICIPALES
        </div>
        <div style="font-size:11px;color:var(--text-dim);margin-top:4px">{{ $config['ordenanza_vigente'] }}</div>
      </div>

      {{-- NÚMERO DE RECIBO --}}
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        <div style="font-size:12px;color:var(--text-soft)">
          <strong style="color:var(--white)">RECIBO N°</strong>
        </div>
        <div style="font-family:'Cinzel',serif;font-size:20px;font-weight:700;color:var(--danger)">
          {{ $recibo->numero_recibo }}
        </div>
      </div>

      {{-- PERÍODO --}}
      <div style="background:#1a3258;border-radius:8px;padding:12px 16px;margin-bottom:16px">
        <span style="font-size:10px;color:var(--text-dim);letter-spacing:2px;text-transform:uppercase">MES: </span>
        <span style="font-size:14px;font-weight:700;color:var(--white)">
          @if($recibo->periodo_desde === $recibo->periodo_hasta)
            {{ strtoupper($recibo->periodo_desde) }}
          @else
            {{ strtoupper($recibo->periodo_desde) }} A {{ strtoupper($recibo->periodo_hasta) }}
          @endif
        </span>
      </div>

      {{-- DATOS DEL CONTRIBUYENTE --}}
      <div style="border:1px solid var(--border);border-radius:8px;padding:16px;margin-bottom:20px">
        <div style="display:grid;grid-template-columns:140px 1fr;gap:8px">
          <div style="font-size:11px;color:var(--text-dim);text-transform:uppercase;letter-spacing:1px">Dirección:</div>
          <div style="font-size:13px;color:var(--white);font-weight:600">
            {{ strtoupper($recibo->contribuyente->direccion) }}
            {{ $recibo->contribuyente->numero_direccion != '0' ? 'N° '.$recibo->contribuyente->numero_direccion : '' }}
          </div>
          <div style="font-size:10px;color:var(--text-dim);text-transform:uppercase;letter-spacing:1px;padding-top:4px;border-top:1px solid var(--border);grid-column:1/-1;margin-top:4px">
            Apellidos, Nombres o Razón Social
          </div>
          <div style="grid-column:1/-1;font-size:15px;font-weight:700;color:var(--white)">
            {{ strtoupper($recibo->contribuyente->nombre) }}
          </div>
        </div>
      </div>

      {{-- DENOMINACIÓN Y ACOTACIÓN --}}
      <div style="border:1px solid var(--border);border-radius:8px;overflow:hidden;margin-bottom:20px">
        <div style="background:#1a3258;padding:10px 16px;text-align:center">
          <span style="font-size:11px;font-weight:700;color:var(--gold-light);letter-spacing:2px;text-transform:uppercase">
            Denominación y Acotación
          </span>
        </div>

        <div style="padding:12px 16px;border-bottom:1px solid var(--border)">
          <span style="font-size:11px;color:var(--text-dim);text-transform:uppercase;letter-spacing:1px">Categoría: </span>
          <span style="font-size:13px;font-weight:700;color:var(--gold-light)">
            {{ strtoupper($recibo->contribuyente->categoria->nombre) }}
          </span>
        </div>

        {{-- DETALLE DE CONCEPTOS --}}
        @foreach($recibo->detalles->sortBy('concepto.orden') as $detalle)
        <div style="padding:12px 16px;border-bottom:1px solid #0f1e3855;display:flex;justify-content:space-between;align-items:center">
          <div>
            <span style="font-size:11px;color:var(--text-dim)">{{ $detalle->concepto->codigo_contable }}</span>
            <span style="font-size:13px;color:var(--white);margin-left:12px">{{ strtoupper($detalle->concepto->nombre) }}</span>
            @if($detalle->meses > 1)
              <span style="font-size:11px;color:var(--text-soft);margin-left:8px">
                (S/ {{ number_format($detalle->precio_unit, 2) }} × {{ $detalle->meses }} meses)
              </span>
            @endif
          </div>
          <div style="font-family:'Cinzel',serif;font-size:15px;font-weight:700;color:var(--white);min-width:80px;text-align:right">
            S/ {{ number_format($detalle->monto, 2) }}
          </div>
        </div>
        @endforeach

        {{-- MORA --}}
        <div style="padding:12px 16px;border-bottom:1px solid #0f1e3855;display:flex;justify-content:space-between">
          <span style="font-size:13px;color:var(--text-soft)">MORA E INTERESES</span>
          <span style="font-size:15px;color:var(--text-soft);min-width:80px;text-align:right">
            @if($recibo->mora_intereses > 0)
              S/ {{ number_format($recibo->mora_intereses, 2) }}
            @else
              S/ —
            @endif
          </span>
        </div>

        {{-- TOTAL --}}
        <div style="padding:16px;background:linear-gradient(90deg,#1a3258,#0d1f3c);display:flex;justify-content:space-between;align-items:center">
          <span style="font-family:'Cinzel',serif;font-size:14px;font-weight:700;color:var(--gold-light);letter-spacing:2px">TOTAL</span>
          <span style="font-family:'Cinzel',serif;font-size:24px;font-weight:700;color:var(--gold)">
            S/ {{ number_format($recibo->total, 2) }}
          </span>
        </div>
      </div>

      {{-- FECHAS --}}
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
        <div style="border:1px solid var(--border);border-radius:8px;padding:12px 16px;text-align:center">
          <div style="font-size:10px;color:var(--text-dim);letter-spacing:1px;text-transform:uppercase">Fecha de Emisión</div>
          <div style="font-size:16px;font-weight:700;color:var(--white);margin-top:6px">
            {{ \Carbon\Carbon::parse($recibo->fecha_emision)->format('d/m/Y') }}
          </div>
        </div>
        <div style="border:1px solid var(--border);border-radius:8px;padding:12px 16px;text-align:center">
          <div style="font-size:10px;color:var(--text-dim);letter-spacing:1px;text-transform:uppercase">Último Día de Pago</div>
          <div style="font-size:16px;font-weight:700;color:var(--danger);margin-top:6px">
            {{ \Carbon\Carbon::parse($recibo->ultimo_dia_pago)->format('d/m/Y') }}
          </div>
        </div>
      </div>

      {{-- PIE --}}
      <div style="border-top:1px solid var(--border);padding-top:16px;text-align:center">
        <div style="font-size:11px;color:var(--text-soft);margin-bottom:12px">
          CANCELAR EN EL PALACIO MUNICIPAL
        </div>
        <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-top:20px">
          <div style="text-align:center">
            <div style="border-top:1px solid var(--border);padding-top:8px;width:180px;font-size:11px;color:var(--text-dim)">
              Firma del Operador<br>
              <span style="color:var(--white)">{{ $recibo->usuario->nombre }}</span>
            </div>
          </div>
          <div style="text-align:center">
            <div style="font-size:12px;color:var(--text-soft);font-style:italic">Trabajando por el cambio</div>
            <div style="border-top:1px solid var(--border);padding-top:8px;width:180px;font-size:11px;color:var(--text-dim);margin-top:8px">
              {{ $config['nombre_alcalde'] }}<br>
              <span style="color:var(--gold)">{{ $config['cargo_alcalde'] }}</span>
            </div>
          </div>
          <div style="text-align:center">
            <div style="border-top:1px solid var(--border);padding-top:8px;width:120px;font-size:11px;color:var(--text-dim)">
              CONTRIBUYENTE
            </div>
          </div>
        </div>
      </div>

   </div>
  </div>
</div>

{{-- CONFIRMAR PAGO / ESTADO --}}
<div style="max-width:700px;margin:16px auto 0">

  @if($recibo->estado === 'pendiente')
  <div style="border:1px solid #c9a84c;border-radius:8px;padding:20px;background:#0f1e38">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px">
      <span style="font-size:18px">⏳</span>
      <span style="color:#e8c97a;font-weight:700;font-size:15px">Pago pendiente de confirmación</span>
    </div>
    <p style="color:#888;font-size:13px;margin:0 0 16px">
      Imprima este recibo y entréguelo al contribuyente.
      Cuando pague en caja, ingrese el número del comprobante para confirmar el pago.
    </p>
    <form method="POST" action="{{ route('historial.confirmar', $recibo->id) }}">
      @csrf
      <div style="display:flex;gap:12px;align-items:flex-end">
        <div style="flex:1">
          <label style="color:#c9a84c;font-size:13px;display:block;margin-bottom:6px">
            N° Recibo de Caja *
          </label>
          <input type="text"
                 name="nro_recibo_caja"
                 class="form-control"
                 placeholder="Ej: C-2026-003421"
                 required
                 style="background:#0a1628;border:1px solid #c9a84c;color:#fff;
                        border-radius:6px;padding:10px 14px;width:100%;font-size:14px">
        </div>
        <button type="submit" style="
            background:#2ecc71;color:#fff;border:none;
            padding:11px 24px;border-radius:6px;
            font-weight:700;font-size:14px;
            white-space:nowrap;cursor:pointer">
          ✔ Confirmar Pago
        </button>
      </div>
    </form>
  </div>

  @elseif($recibo->estado === 'pagado')
  <div style="border:1px solid #2ecc71;border-radius:8px;padding:16px 20px;
              background:#0f1e38;display:flex;align-items:center;gap:14px">
    <span style="color:#2ecc71;font-size:24px">✔</span>
    <div>
      <div style="color:#2ecc71;font-weight:700;font-size:15px">Pago confirmado</div>
      <div style="color:#888;font-size:13px;margin-top:4px">
        N° Caja: <strong style="color:#fff">{{ $recibo->nro_recibo_caja }}</strong>
        &nbsp;·&nbsp;
        {{ \Carbon\Carbon::parse($recibo->fecha_emision)->format('d/m/Y H:i') }}
      </div>
    </div>
  </div>

  @elseif($recibo->estado === 'anulado')
  <div style="border:1px solid #e74c3c;border-radius:8px;padding:16px 20px;
              background:#0f1e38;display:flex;align-items:center;gap:14px">
    <span style="color:#e74c3c;font-size:24px">✖</span>
    <div>
      <div style="color:#e74c3c;font-weight:700;font-size:15px">Recibo anulado</div>
      <div style="color:#888;font-size:13px;margin-top:4px">
        {{ $recibo->motivo_anulacion }}
      </div>
    </div>
  </div>
  @endif

</div>

@endsection

@push('styles')
<style>
@media print {
  .sidebar, .topbar, .alert, button, .btn { display: none !important; }
  .main { margin-left: 0 !important; }
  .content { padding: 0 !important; }
  #recibo-a4 {
    background: white !important;
    color: black !important;
    border: none !important;
    box-shadow: none !important;
    max-width: 100% !important;
  }
  #recibo-a4 * {
    color: black !important;
    background: white !important;
    border-color: #ccc !important;
  }
}
</style>
@endpush

@push('scripts')
<script>
function imprimirTermico() {
  let ventana = window.open('', '_blank', 'width=350,height=600');
  ventana.document.write(`
    <html><head>
    <style>
      body { font-family: monospace; font-size: 12px; width: 280px; margin: 0; padding: 8px; }
      .center { text-align: center; }
      .bold { font-weight: bold; }
      .line { border-top: 1px dashed #000; margin: 6px 0; }
      .row { display: flex; justify-content: space-between; }
      .big { font-size: 16px; font-weight: bold; }
    </style>
    </head><body>
    <div class="center bold">{{ strtoupper(substr($config['nombre_municipalidad'], 0, 30)) }}</div>
    <div class="center">{{ $config['ordenanza_vigente'] }}</div>
    <div class="line"></div>
    <div class="center bold">RECIBO N° {{ $recibo->numero_recibo }}</div>
    <div class="center">
      @if($recibo->periodo_desde === $recibo->periodo_hasta)
        {{ strtoupper($recibo->periodo_desde) }}
      @else
        {{ strtoupper($recibo->periodo_desde) }} A {{ strtoupper($recibo->periodo_hasta) }}
      @endif
    </div>
    <div class="center">{{ \Carbon\Carbon::parse($recibo->fecha_emision)->format('d/m/Y H:i') }}</div>
    <div class="line"></div>
    <div class="bold">{{ strtoupper(substr($recibo->contribuyente->nombre, 0, 35)) }}</div>
    <div>Cod: {{ str_pad($recibo->contribuyente->codigo, 5, '0', STR_PAD_LEFT) }} Cat: {{ $recibo->contribuyente->categoria->nombre }}</div>
    <div class="line"></div>
    @foreach($recibo->detalles->sortBy('concepto.orden') as $detalle)
    <div class="row"><span>{{ strtoupper(substr($detalle->concepto->nombre, 0, 20)) }}</span><span>S/ {{ number_format($detalle->monto, 2) }}</span></div>
    @endforeach
    @if($recibo->mora_intereses > 0)
    <div class="row"><span>MORA E INTERESES</span><span>S/ {{ number_format($recibo->mora_intereses, 2) }}</span></div>
    @endif
    <div class="line"></div>
    <div class="row big"><span>TOTAL:</span><span>S/ {{ number_format($recibo->total, 2) }}</span></div>
    <div class="line"></div>
    <div class="center">Emision: {{ \Carbon\Carbon::parse($recibo->fecha_emision)->format('d/m/Y') }}</div>
    <div class="center">Ult.pago: {{ \Carbon\Carbon::parse($recibo->ultimo_dia_pago)->format('d/m/Y') }}</div>
    <div class="line"></div>
    <div class="center">CANCELAR EN PALACIO MUNICIPAL</div>
    <div class="center">{{ $config['nombre_alcalde'] }}</div>
    <div class="center">{{ $config['cargo_alcalde'] }}</div>
    </body></html>
  `);
  ventana.document.close();
  ventana.print();
}
</script>
@endpush