@extends('layouts.app')

@section('titulo', 'Contribuyentes')
@section('subtitulo', 'Lista del padrón municipal')

@section('topbar_actions')
  <a href="{{ route('contribuyentes.create') }}" class="btn btn-gold">
    + Nuevo Contribuyente
  </a>
@endsection

@section('content')

<div class="card">
  <div class="card-header">
    <span class="card-title">Padrón de Contribuyentes</span>
    <span style="font-size:12px; color:var(--text-dim)">
      {{ $contribuyentes->total() }} registros
    </span>
  </div>
  <div class="card-body">

    {{-- FILTROS --}}
    <form method="GET" action="{{ route('contribuyentes.index') }}">
      <div class="filters">
        <input
          type="text"
          name="buscar"
          class="filter-input"
          placeholder="🔍 Buscar por nombre o código..."
          value="{{ request('buscar') }}"
          style="flex:1; min-width:200px"
        >
        <select name="categoria_id" class="filter-input">
          <option value="">Todas las categorías</option>
          @foreach($categorias as $cat)
            <option value="{{ $cat->id }}" {{ request('categoria_id') == $cat->id ? 'selected' : '' }}>
              {{ $cat->nombre }}
            </option>
          @endforeach
        </select>
        <select name="estado" class="filter-input">
          <option value="">Todos los estados</option>
          <option value="activo"   {{ request('estado') == 'activo'   ? 'selected' : '' }}>Activo</option>
          <option value="inactivo" {{ request('estado') == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
        </select>
        <button type="submit" class="btn btn-gold">Filtrar</button>
        <a href="{{ route('contribuyentes.index') }}" class="btn btn-outline">Limpiar</a>
      </div>
    </form>

    {{-- TABLA --}}
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Código</th>
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Categoría</th>
            <th>Desde</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($contribuyentes as $c)
          <tr>
            <td style="color:var(--gold);font-weight:600">{{ str_pad($c->codigo, 5, '0', STR_PAD_LEFT) }}</td>
            <td style="font-weight:600; color:var(--white)">{{ $c->nombre }}</td>
            <td style="color:var(--text-soft)">
              {{ $c->direccion }}
              @if($c->numero_direccion && $c->numero_direccion != '0')
                N° {{ $c->numero_direccion }}
              @endif
            </td>
            <td>{{ $c->categoria->nombre }}</td>
            <td style="color:var(--text-soft)">{{ \Carbon\Carbon::parse($c->fecha_inicio_cobro)->format('d/m/Y') }}</td>
            <td><span class="badge badge-{{ $c->estado }}">{{ ucfirst($c->estado) }}</span></td>
            <td>
              <div style="display:flex; gap:8px">
                <a href="{{ route('contribuyentes.show', $c->id) }}" class="btn btn-outline btn-sm">Ver</a>
                <a href="{{ route('contribuyentes.edit', $c->id) }}" class="btn btn-gold btn-sm">Editar</a>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" style="text-align:center; color:var(--text-dim); padding:32px">
              No se encontraron contribuyentes
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- PAGINACIÓN --}}
    @if($contribuyentes->hasPages())
      <div class="pagination">
        @if($contribuyentes->onFirstPage())
          <span>«</span>
        @else
          <a href="{{ $contribuyentes->previousPageUrl() }}">«</a>
        @endif

        @foreach($contribuyentes->getUrlRange(1, $contribuyentes->lastPage()) as $page => $url)
          @if($page == $contribuyentes->currentPage())
            <span class="active">{{ $page }}</span>
          @else
            <a href="{{ $url }}">{{ $page }}</a>
          @endif
        @endforeach

        @if($contribuyentes->hasMorePages())
          <a href="{{ $contribuyentes->nextPageUrl() }}">»</a>
        @else
          <span>»</span>
        @endif
      </div>
    @endif

  </div>
</div>

@endsection