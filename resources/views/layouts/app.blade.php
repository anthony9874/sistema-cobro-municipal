<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Sistema de Cobro Municipal')</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Raleway:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root {
    --navy:       #0a1628;
    --navy-mid:   #112240;
    --navy-soft:  #1a3258;
    --navy-card:  #0f1e38;
    --gold:       #c9a84c;
    --gold-light: #e8c97a;
    --white:      #ffffff;
    --text-main:  #cdd8ee;
    --text-soft:  #7a96c2;
    --text-dim:   #3a5a8a;
    --border:     #1e3a60;
    --success:    #2ecc71;
    --danger:     #e74c3c;
    --warning:    #f39c12;
    --sidebar-w:  240px;
  }

  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: 'Raleway', sans-serif; background: var(--navy); color: var(--text-main); min-height: 100vh; display: flex; }

  /* SIDEBAR */
  .sidebar { width: var(--sidebar-w); min-height: 100vh; background: linear-gradient(180deg, #0d1f3c 0%, #091528 100%); border-right: 1px solid var(--border); display: flex; flex-direction: column; position: fixed; top: 0; left: 0; z-index: 100; }
  .sidebar-logo { padding: 28px 20px 24px; border-bottom: 1px solid var(--border); text-align: center; }
  .logo-shield { width: 52px; height: 52px; background: linear-gradient(145deg, #b8872e, #e8c97a); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; font-size: 22px; box-shadow: 0 4px 16px #c9a84c40; }
  .logo-text { font-family: 'Cinzel', serif; font-size: 10px; color: var(--gold-light); letter-spacing: 1px; line-height: 1.6; text-transform: uppercase; }
  .logo-sub { font-size: 9px; color: var(--text-dim); letter-spacing: 1.5px; margin-top: 3px; }
   .sidebar-nav { flex: 1; padding: 16px 0; overflow-y: scroll; max-height: calc(100vh - 180px); }
  .nav-section { padding: 8px 16px 4px; font-size: 9px; color: var(--text-dim); letter-spacing: 2px; text-transform: uppercase; font-weight: 600; margin-top: 8px; }
  .nav-item { display: flex; align-items: center; gap: 12px; padding: 11px 20px; color: var(--text-soft); font-size: 13px; font-weight: 500; cursor: pointer; transition: all 0.2s; position: relative; text-decoration: none; }
  .nav-item:hover { color: var(--white); background: #ffffff08; }
  .nav-item.active { color: var(--gold-light); background: linear-gradient(90deg, #c9a84c15, transparent); }
  .nav-item.active::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 3px; background: var(--gold); border-radius: 0 2px 2px 0; }
  .nav-icon { font-size: 16px; width: 20px; text-align: center; }
  .nav-badge { margin-left: auto; background: var(--danger); color: white; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 10px; }
  .sidebar-user { padding: 16px 20px; border-top: 1px solid var(--border); display: flex; align-items: center; gap: 12px; }
  .user-avatar { width: 34px; height: 34px; background: linear-gradient(135deg, #1a4a90, #2a6acc); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; }
  .user-info { flex: 1; min-width: 0; }
  .user-name { font-size: 12px; font-weight: 600; color: var(--white); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .user-role { font-size: 10px; color: var(--gold); letter-spacing: 1px; text-transform: uppercase; }
  .btn-logout { background: none; border: none; cursor: pointer; color: var(--text-dim); font-size: 16px; transition: color 0.2s; padding: 4px; }
  .btn-logout:hover { color: var(--danger); }

  /* MAIN */
  .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
  .topbar { padding: 18px 32px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; background: #0d1f3caa; position: sticky; top: 0; z-index: 50; }
  .topbar-title { font-family: 'Cinzel', serif; font-size: 16px; color: var(--white); letter-spacing: 1px; }
  .topbar-sub { font-size: 12px; color: var(--text-soft); margin-top: 2px; }
  .content { padding: 32px; flex: 1; }

  /* ALERTS */
  .alert { padding: 14px 18px; border-radius: 10px; margin-bottom: 24px; font-size: 13px; display: flex; align-items: center; gap: 10px; }
  .alert-success { background: #2ecc7118; border: 1px solid #2ecc7133; color: #2ecc71; }
  .alert-error   { background: #e74c3c18; border: 1px solid #e74c3c33; color: #e74c3c; }
  .alert-warning { background: #f39c1218; border: 1px solid #f39c1233; color: #f39c12; }

  /* CARDS */
  .card { background: var(--navy-card); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; margin-bottom: 24px; }
  .card-header { padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
  .card-title { font-family: 'Cinzel', serif; font-size: 13px; color: var(--gold-light); letter-spacing: 1px; }
  .card-body { padding: 24px; }

  /* BUTTONS */
  .btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 8px; font-family: 'Raleway', sans-serif; font-size: 13px; font-weight: 600; cursor: pointer; border: none; transition: all 0.2s; text-decoration: none; }
  .btn-gold { background: linear-gradient(135deg, #b8872e, #e8c97a); color: var(--navy); box-shadow: 0 4px 14px #c9a84c30; }
  .btn-gold:hover { transform: translateY(-1px); box-shadow: 0 6px 18px #c9a84c50; }
  .btn-outline { background: transparent; color: var(--text-soft); border: 1px solid var(--border); }
  .btn-outline:hover { border-color: var(--gold); color: var(--gold-light); }
  .btn-danger { background: #e74c3c22; color: var(--danger); border: 1px solid #e74c3c44; }
  .btn-danger:hover { background: #e74c3c33; }
  .btn-sm { padding: 6px 14px; font-size: 12px; }

  /* TABLE */
  .table-wrap { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; }
  th { padding: 12px 16px; font-size: 10px; color: var(--text-dim); letter-spacing: 2px; text-transform: uppercase; text-align: left; border-bottom: 1px solid var(--border); font-weight: 600; }
  td { padding: 13px 16px; font-size: 13px; color: var(--text-main); border-bottom: 1px solid #0f1e3855; }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: #ffffff04; }

  /* BADGE */
  .badge { display: inline-block; padding: 3px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; }
  .badge-activo   { background: #2ecc7122; color: #2ecc71; border: 1px solid #2ecc7133; }
  .badge-inactivo { background: #e74c3c22; color: #e74c3c; border: 1px solid #e74c3c33; }

  /* FORM */
  .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  .form-group { display: flex; flex-direction: column; gap: 8px; }
  .form-group.full { grid-column: 1 / -1; }
  .form-label { font-size: 11px; font-weight: 600; color: var(--gold-light); letter-spacing: 1.5px; text-transform: uppercase; }
  .form-input { padding: 12px 16px; background: #0a1628cc; border: 1px solid #2a4a7a; border-radius: 8px; color: var(--white); font-family: 'Raleway', sans-serif; font-size: 14px; outline: none; transition: all 0.3s; }
  .form-input:focus { border-color: var(--gold); box-shadow: 0 0 0 3px #c9a84c18; }
  .form-input.error { border-color: var(--danger); }
  select.form-input option { background: #112240; }
  .form-error { font-size: 11px; color: var(--danger); }

  /* FILTERS */
  .filters { display: flex; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
  .filter-input { padding: 10px 16px; background: #0a1628cc; border: 1px solid #2a4a7a; border-radius: 8px; color: var(--white); font-family: 'Raleway', sans-serif; font-size: 13px; outline: none; transition: border-color 0.2s; }
  .filter-input:focus { border-color: var(--gold); }
  .filter-input::placeholder { color: #3a5a8a; }

  /* PAGINATION */
  .pagination { display: flex; gap: 6px; margin-top: 20px; justify-content: center; }
  .pagination a, .pagination span { padding: 8px 14px; border-radius: 6px; font-size: 13px; background: var(--navy-card); border: 1px solid var(--border); color: var(--text-soft); text-decoration: none; transition: all 0.2s; }
  .pagination a:hover { border-color: var(--gold); color: var(--gold); }
  .pagination .active { background: var(--gold); color: var(--navy); border-color: var(--gold); font-weight: 700; }
</style>
</head>
<body>

<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="logo-shield">🏛️</div>
    <div class="logo-text">Municipalidad Distrital<br>de San Mateo</div>
    <div class="logo-sub">Sistema de Cobro</div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section">Principal</div>
    <a class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
      <span class="nav-icon">📊</span> Dashboard
    </a>

    <div class="nav-section">Cobro</div>
  <a class="nav-item {{ request()->routeIs('cobro.*') ? 'active' : '' }}" href="{{ route('cobro.buscar') }}">
      <span class="nav-icon">💳</span> Emitir Recibo
    </a>
  <a class="nav-item {{ request()->routeIs('historial.*') ? 'active' : '' }}" href="{{ route('historial.index') }}">
      <span class="nav-icon">📋</span> Historial de Pagos
    </a>

    <div class="nav-section">Contribuyentes</div>
    <a class="nav-item {{ request()->routeIs('contribuyentes.*') ? 'active' : '' }}" href="{{ route('contribuyentes.index') }}">
      <span class="nav-icon">👥</span> Lista Contribuyentes
   <a class="nav-item {{ request()->routeIs('reportes.morosidad') ? 'active' : '' }}" href="{{ route('reportes.morosidad') }}">
      <span class="nav-icon">⚠️</span> Ver Deudas
    </a>

    @if(auth()->user()->isAdmin())
    <div class="nav-section">Administración</div>
    <a class="nav-item {{ request()->routeIs('periodos.*') ? 'active' : '' }}" href="{{ route('periodos.index') }}">
      <span class="nav-icon">📆</span> Períodos
    </a>
     <a class="nav-item {{ request()->routeIs('reportes.*') ? 'active' : '' }}" href="{{ route('reportes.index') }}">
      <span class="nav-icon">📈</span> Reportes
    </a>
    <a class="nav-item" href="#">
      <span class="nav-icon">⚙️</span> Configuración
    </a>
    <a class="nav-item" href="#">
      <span class="nav-icon">👤</span> Usuarios
    </a>
    @endif
  </nav>

  <div class="sidebar-user">
    <div class="user-avatar">👤</div>
    <div class="user-info">
      <div class="user-name">{{ auth()->user()->nombre }}</div>
      <div class="user-role">{{ auth()->user()->rol }}</div>
    </div>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="btn-logout" title="Cerrar sesión">⏻</button>
    </form>
  </div>
</aside>

<main class="main">
  <div class="topbar">
    <div>
      <div class="topbar-title">@yield('titulo', 'Dashboard')</div>
      <div class="topbar-sub">@yield('subtitulo', '')</div>
    </div>
    <div>@yield('topbar_actions')</div>
  </div>

  <div class="content">
    @if(session('success'))
      <div class="alert alert-success">✔ {{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-error">✖ {{ session('error') }}</div>
    @endif

    @yield('content')
  </div>
</main>
@stack('scripts')
</body>
</html>