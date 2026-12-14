<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perfil</title>
  <style>
    body {
      margin: 0;
      padding: 40px 20px;
      background-color: #f8f8f8;
      font-family: "Inter", system-ui, sans-serif;
    }

    .pagina {
      max-width: 720px;
      margin: 0 auto;
    }

    .caixa {
      background-color: white;
      border: 1px solid #e5e5e5;
      border-radius: 12px;
      overflow: hidden;
      margin-bottom: 20px;
    }

    /* Perfil */
    .faixa {
      height: 95px;
      background-color: #e30613;
    }

    .info {
      display: flex;
      align-items: flex-start;
      padding: 0 22px;
    }

    .avatar {
      width: 56px;
      height: 56px;
      margin-top: -30px;
      background-color: #e30613;
      color: white;
      border: 3px solid white;
      border-radius: 10px;
      text-align: center;
      line-height: 56px;
      font-size: 26px;
      font-weight: bold;
    }

    .nome {
      margin-left: 14px;
      padding-top: 6px;
    }

    .nome h2 {
      margin: 0;
      font-size: 18px;
      color: #222;
    }

    .nome p {
      margin: 4px 0 0;
      font-size: 12px;
      color: #666;
    }

    .nivel {
      margin-left: auto;
      margin-top: 10px;
      background-color: #f0f0f0;
      color: #444;
      font-size: 11px;
      font-weight: bold;
      padding: 6px 12px;
      border-radius: 20px;
    }

    .numeros {
      display: flex;
      justify-content: space-between;
      text-align: center;
      margin: 22px 22px 0;
      padding: 20px 0;
      border-top: 1px solid #e5e5e5;
    }

    .numeros div {
      width: 33%;
    }

    .numeros strong {
      display: block;
      font-size: 18px;
      color: #e30613;
    }

    .numeros span {
      font-size: 11px;
      color: #666;
    }

    /* Separadores */
    .abas {
      display: flex;
      padding: 4px;
    }

    .aba {
      width: 50%;
      padding: 12px 0;
      text-align: center;
      font-size: 13px;
      font-weight: bold;
      color: #666;
      border-radius: 6px;
    }

    .ativa {
      background-color: #f0f0f0;
      color: #222;
    }

    /* Configurações */
    .titulo {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 24px 21px;
      border-bottom: 1px solid #e5e5e5;
    }

    .titulo h3 {
      margin: 0 0 6px;
      font-size: 18px;
      color: #222;
    }

    .titulo p {
      margin: 0;
      font-size: 13px;
      color: #666;
    }

    .editar {
      padding: 10px 16px;
      background-color: white;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      font-weight: bold;
      color: #333;
      cursor: pointer;
    }

    .dados {
      padding: 14px 20px 8px;
    }

    .linha {
      display: flex;
      margin-bottom: 14px;
      font-size: 13px;
    }

    .linha span {
      width: 143px;
      color: #666;
    }

    .linha strong {
      color: #222;
    }

    /* Ecrã pequeno */
    @media (max-width: 600px) {
      .titulo {
        flex-direction: column;
        align-items: flex-start;
      }

      .editar {
        margin-top: 14px;
      }

      .linha {
        flex-direction: column;
      }

      .linha span {
        margin-bottom: 4px;
      }

      .nome p {
        font-size: 11px;
      }
    }
      body {
      margin: 0;
      font-family: "Inter", system-ui, sans-serif;
      background-color: white;
    }

    .menu {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 14px 60px;
      border-top: 1px solid #ddd;
      border-bottom: 1px solid #ddd;
      background-color: white;
    }

    .logo h1 {
      margin: 0;
      font-size: 22px;
      color: black;
    }

    .logo p {
      margin: 4px 0 0;
      font-size: 10px;
      color: #c00000;
      text-transform: uppercase;
    }

    /* o botão e a caixa ficam escondidos no ecrã grande */
    .icone-menu {
      display: none;
      font-size: 28px;
      color: #c00000;
      cursor: pointer;
    }

    #abrir {
      display: none;
    }

    .links {
      display: flex;
      align-items: center;
    }

    .links a {
      margin-left: 34px;
      font-size: 14px;
      color: var(--muted);
      text-decoration: none;
    }

    .links a:hover {
      text-decoration: underline;
      
    }

    .perfil {
      width: 34px;
      height: 34px;
      margin-left: 24px;
      background-color: #c00000;
      color: white;
      border-radius: 50%;
      text-align: center;
      line-height: 34px;
      font-size: 13px;
    }

    .sair {
      margin-left: 22px;
      font-size: 20px;
      color: #222;
    }

    /* Ecrã pequeno */
    @media (max-width: 800px) {
      .menu {
        flex-wrap: wrap;
        padding: 14px 20px;
      }

      /* mostra o ícone */
      .icone-menu {
        display: block;
      }

      /* esconde as opções */
      .links {
        display: none;
        width: 100%;
        flex-direction: column;
        align-items: flex-start;
        margin-top: 14px;
        border-top: 1px solid #ddd;
        padding-top: 10px;
      }

      /* quando clica no ícone, mostra as opções */
      #abrir:checked ~ .links {
        display: flex;
      }

      .links a {
        margin: 0;
        padding: 12px 0;
        width: 100%;
        font-size: 16px;
      }

      .perfil {
        margin: 10px 0;
      }

      .sair {
        margin: 6px 0;
      }
    }
  


  

  </style>
    <link rel="stylesheet" href="../styles/global.css">
</head>
<body>
    <div class="menu">
    <div class="logo">
      <h1>Kizola</h1>
      <p>Doar · Transformar</p>
    </div>

    <input type="checkbox" id="abrir">
    <label for="abrir" class="icone-menu">☰</label>

    <div class="links">
      <a href="../pages/dashboard.php">Painel de controlo</a>
      <a href="../pages/doar.php">Doar</a>
      <a href="../pages/recompensas.php">Recompensas</a>
      <a href="../pages/lideres.php">Quadro de líderes</a>
      <div class="perfil">G</div>
      <span class="sair">↪</span>
    </div>
  </div>

  <div class="pagina">

    <!-- Perfil -->
    <div class="caixa">
      <div class="faixa"></div>

      <div class="info">
        <div class="avatar">G</div>
        <div class="nome">
          <h2>Gasparpaulo684</h2>
          <p>gasparpaulo684@gmail.com</p>
        </div>
        <div class="nivel">Prata</div>
      </div>

      <div class="numeros">
        <div>
          <strong>1.600</strong>
          <span>Pontos</span>
        </div>
        <div>
          <strong>6</strong>
          <span>Doações</span>
        </div>
        <div>
          <strong>kz 200,00</strong>
          <span>Total doado</span>
        </div>
      </div>
    </div>

    <!-- Separadores -->
    <div class="caixa abas">
      <div class="aba">Histórico de doações</div>
      <div class="aba ativa">Configurações</div>
    </div>

    <!-- Configurações da conta -->
    <div class="caixa">
      <div class="titulo">
        <div>
          <h3>Configurações da conta</h3>
          <p>Gerencie suas informações pessoais.</p>
        </div>
        <button class="editar">Editar perfil</button>
      </div>

      <div class="dados">
        <div class="linha">
          <span>Nome completo</span>
          <strong>Gasparpaulo684</strong>
        </div>
        <div class="linha">
          <span>Endereço de e-mail</span>
          <strong>gasparpaulo684@gmail.com</strong>
        </div>
      </div>
    </div>

  </div>

</body>
</html>