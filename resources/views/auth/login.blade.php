<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Iniciar Sesión — Sistema de Cobro Municipal</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  :root {
    --navy:      #0a1628;
    --navy-mid:  #112240;
    --navy-soft: #1a3258;
    --gold:      #c9a84c;
    --gold-light:#e8c97a;
    --white:     #ffffff;
    --text-soft: #7a96c2;
    --text-dim:  #3a5a8a;
    --border:    #1e3a60;
    --danger:    #e74c3c;
  }

  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    min-height: 100vh;
    font-family: 'Raleway', sans-serif;
    background: var(--navy);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
  }

  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background:
      radial-gradient(ellipse 80% 60% at 20% 0%, #1a3a6e22 0%, transparent 60%),
      radial-gradient(ellipse 60% 80% at 80% 100%, #c9a84c18 0%, transparent 60%),
      repeating-linear-gradient(45deg, transparent, transparent 40px, #ffffff04 40px, #ffffff04 41px);
    pointer-events: none;
  }

  .orb { position: fixed; border-radius: 50%; filter: blur(80px); pointer-events: none; }
  .orb-1 { width: 400px; height: 400px; background: radial-gradient(circle, #1a4a9022 0%, transparent 70%); top: -100px; left: -100px; }
  .orb-2 { width: 350px; height: 350px; background: radial-gradient(circle, #c9a84c15 0%, transparent 70%); bottom: -80px; right: -80px; }

  .login-wrapper {
    position: relative;
    z-index: 10;
    width: 100%;
    max-width: 440px;
    padding: 20px;
    animation: fadeUp 0.8s ease forwards;
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .login-card {
    background: linear-gradient(160deg, #1a3258ee 0%, #0d1f3cee 100%);
    border: 1px solid #c9a84c33;
    border-radius: 20px;
    padding: 50px 44px 44px;
    box-shadow: 0 30px 80px #00000080, 0 0 0 1px #ffffff08, inset 0 1px 0 #c9a84c22;
  }

  .login-header { text-align: center; margin-bottom: 38px; }

  .shield-container {
    width: 90px; height: 90px;
    margin: 0 auto 20px;
    background: linear-gradient(145deg, #c9a84c, #e8c97a);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 0 0 6px #c9a84c18, 0 0 0 12px #c9a84c0a, 0 8px 30px #c9a84c40;
    animation: pulse-glow 3s ease-in-out infinite;
    font-size: 38px;
  }

  @keyframes pulse-glow {
    0%, 100% { box-shadow: 0 0 0 6px #c9a84c18, 0 0 0 12px #c9a84c0a, 0 8px 30px #c9a84c40; }
    50%       { box-shadow: 0 0 0 8px #c9a84c28, 0 0 0 16px #c9a84c14, 0 8px 40px #c9a84c60; }
  }

  .municipalidad-nombre {
    font-family: 'Cinzel', serif;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--gold-light);
    letter-spacing: 1.5px;
    text-transform: uppercase;
    line-height: 1.5;
    margin-bottom: 6px;
  }

  .sistema-nombre { font-size: 11px; color: #8aa4cc; letter-spacing: 2px; text-transform: uppercase; }

  .divider { display: flex; align-items: center; gap: 12px; margin-bottom: 32px; }
  .divider-line { flex: 1; height: 1px; background: linear-gradient(90deg, transparent, #c9a84c44, transparent); }
  .divider-diamond { width: 6px; height: 6px; background: var(--gold); transform: rotate(45deg); opacity: 0.7; }

  .form-title { font-family: 'Cinzel', serif; font-size: 11px; color: #8aa4cc; letter-spacing: 3px; text-transform: uppercase; text-align: center; margin-bottom: 28px; }

  /* Error general */
  .alert-error {
    background: #e74c3c18;
    border: 1px solid #e74c3c44;
    border-radius: 8px;
    padding: 12px 16px;
    margin-bottom: 20px;
    color: #e74c3c;
    font-size: 13px;
    text-align: center;
  }

  .field-group { margin-bottom: 20px; }
  .field-label { display: block; font-size: 11px; font-weight: 600; color: var(--gold-light); letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 8px; }

  .field-input-wrap { position: relative; }

  .field-icon { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); font-size: 16px; color: #4a6fa5; transition: color 0.3s; pointer-events: none; }

  .field-input {
    width: 100%;
    padding: 14px 16px 14px 46px;
    background: #0a1628cc;
    border: 1px solid #2a4a7a;
    border-radius: 10px;
    color: var(--white);
    font-family: 'Raleway', sans-serif;
    font-size: 14px;
    font-weight: 500;
    outline: none;
    transition: all 0.3s ease;
  }

  .field-input::placeholder { color: #3a5a8a; }
  .field-input:focus { border-color: var(--gold); background: #0d1f3c; box-shadow: 0 0 0 3px #c9a84c18; }
  .field-input.error { border-color: var(--danger); }
  .field-input:focus ~ .field-icon { color: var(--gold); }

  .field-error { font-size: 11px; color: var(--danger); margin-top: 6px; padding-left: 4px; }

  .btn-login {
    width: 100%;
    padding: 15px;
    margin-top: 10px;
    background: linear-gradient(135deg, #b8872e 0%, #c9a84c 40%, #e8c97a 100%);
    border: none;
    border-radius: 10px;
    color: var(--navy);
    font-family: 'Cinzel', serif;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 6px 24px #c9a84c35;
  }

  .btn-login:hover { transform: translateY(-2px); box-shadow: 0 10px 32px #c9a84c55; }
  .btn-login:active { transform: translateY(0); }

  .login-footer { text-align: center; margin-top: 28px; padding-top: 24px; border-top: 1px solid #1e3a60; }
  .footer-text { font-size: 10.5px; color: #3a5a8a; letter-spacing: 1px; text-transform: uppercase; }
  .footer-ordenanza { font-size: 10px; color: #2a4a6a; margin-top: 4px; }

  .year-badge { position: fixed; bottom: 24px; right: 28px; font-family: 'Cinzel', serif; font-size: 11px; color: #2a4060; letter-spacing: 2px; }
</style>
</head>
<body>

<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<div class="login-wrapper">
  <div class="login-card">

    <div class="login-header">
      <div class="shield-container">🏛️</div>
      <div class="municipalidad-nombre">Municipalidad Distrital<br>de San Mateo</div>
      <div class="sistema-nombre">Sistema de Cobro Municipal</div>
    </div>

    <div class="divider">
      <div class="divider-line"></div>
      <div class="divider-diamond"></div>
      <div class="divider-line"></div>
    </div>

    <div class="form-title">Acceso al Sistema</div>

    {{-- Error general --}}
    @if ($errors->any())
      <div class="alert-error">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
      @csrf

      <div class="field-group">
        <label class="field-label">Correo Electrónico</label>
        <div class="field-input-wrap">
          <input
            type="email"
            name="email"
            class="field-input {{ $errors->has('email') ? 'error' : '' }}"
            placeholder="correo@municipalidad.com"
            value="{{ old('email') }}"
            autocomplete="off"
          >
          <span class="field-icon">👤</span>
        </div>
        @error('email')
          <div class="field-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="field-group">
        <label class="field-label">Contraseña</label>
        <div class="field-input-wrap">
          <input
            type="password"
            name="password"
            class="field-input {{ $errors->has('password') ? 'error' : '' }}"
            placeholder="••••••••"
          >
          <span class="field-icon">🔒</span>
        </div>
        @error('password')
          <div class="field-error">{{ $message }}</div>
        @enderror
      </div>

      <button type="submit" class="btn-login">Ingresar al Sistema</button>

    </form>

    <div class="login-footer">
      <div class="footer-text">Agua Potable y Arbitrios Municipales</div>
      <div class="footer-ordenanza">Ord. N° 005-2020/CM-MDSM</div>
    </div>

  </div>
</div>

<div class="year-badge">© 2026</div>

</body>
</html>