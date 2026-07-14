<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion - StockFactPME</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <style>
    .auth-wrap{min-height:100vh;display:flex;align-items:center;justify-content:center;
      background:linear-gradient(135deg,#15224f 0%,#1b2c63 55%,#1f5fd6 140%);padding:24px;}
    .auth-card{width:100%;max-width:400px;background:#fff;border-radius:16px;
      box-shadow:0 18px 50px rgba(8,16,40,.35);padding:34px 30px;}
    .auth-brand{text-align:center;margin-bottom:6px;}
    .auth-brand .dot{display:inline-block;width:46px;height:46px;border-radius:12px;
      background:#15224f;color:#fff;font-weight:800;line-height:46px;font-size:18px;}
    .auth-title{text-align:center;color:#15224f;font-size:20px;font-weight:800;margin:14px 0 2px;}
    .auth-sub{text-align:center;color:#5a6b7a;font-size:13px;margin-bottom:22px;}
    .auth-field{margin-bottom:14px;}
    .auth-field label{display:block;font-size:12.5px;color:#23304a;font-weight:600;margin-bottom:6px;}
    .auth-field input[type=email],.auth-field input[type=password]{width:100%;box-sizing:border-box;
      padding:11px 13px;border:1px solid #cdd6e8;border-radius:10px;font-size:14px;color:#23304a;}
    .auth-field input:focus{outline:none;border-color:#1f5fd6;box-shadow:0 0 0 3px #eaf1fe;}
    .auth-row{display:flex;align-items:center;justify-content:space-between;margin:6px 0 18px;font-size:12.5px;color:#5a6b7a;}
    .auth-btn{width:100%;padding:12px;border:none;border-radius:10px;background:#1f5fd6;color:#fff;
      font-size:15px;font-weight:700;cursor:pointer;}
    .auth-btn:hover{background:#184fb6;}
    .auth-err{background:#fdecec;border-left:3px solid #d64545;color:#9a2b2b;padding:10px 12px;
      border-radius:8px;font-size:13px;margin-bottom:16px;}
    .auth-foot{text-align:center;color:#9aa6b8;font-size:11.5px;margin-top:20px;}
    .auth-foot b{color:#b8923f;}
  </style>
</head>
<body>
  <div class="auth-wrap">
    <div class="auth-card">
      <div class="auth-brand"><span class="dot">SF</span></div>
      <div class="auth-title">StockFactPME</div>
      <div class="auth-sub">Gestion de stock, facturation et comptabilite</div>

      @if ($errors->any())
        <div class="auth-err">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <div class="auth-field">
          <label for="uti_email">Adresse e-mail</label>
          <input type="email" id="uti_email" name="uti_email"
                 value="{{ old('uti_email') }}" required autofocus placeholder="admin@stockfactpme.test">
        </div>
        <div class="auth-field">
          <label for="uti_mot_de_passe">Mot de passe</label>
          <input type="password" id="uti_mot_de_passe" name="uti_mot_de_passe" required placeholder="Votre mot de passe">
        </div>
        <div style="height:4px;"></div>
        <button type="submit" class="auth-btn">Se connecter</button>
      </form>

      <div class="auth-foot">Plateforme conforme au referentiel <b>SYSCOHADA</b></div>
    </div>
  </div>
</body>
</html>
