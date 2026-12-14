<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../styles/recompensas-1.css">
    <style>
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


    <link rel="stylesheet" href="../styles/global.css">
</head>
<body>
  
    <section class="cards">

        <div class="line-0">
            <div class="card">
          <img src="../assets/image/reward-nike.jpg" alt="">
            <div class="descricao">
            <span>Nike</span>
            <h1>20% off</h1>
            <span>Válido em toda a loja</span>
            </div>
             <div class="buttom">
        
                <button>resgatar recompensa</button>
            </div>
        </div>

        <div class="card">
          <img src="../assets/image/reward-mcdonalds.jpg" alt="">
            <div class="descricao">
            <span>McDonald's</span>
            <h1>Big Mac grátis</h1>
            <span>Resgatar seu Big Mac</span>
            </div>
             <div class="buttom">
                
                <button>resgatar recompensa</button>
            </div>
        </div>

        <div class="card">
          <img src="../assets/image/reward-zara.jpg" alt="">
            <div class="descricao">
        
                <span>Zara</span>
            <h1>15% off</h1>
            <span>Em todas as lojas</span>
            
            </div>
            <div class="buttom">
                
                <button>resgatar recompensa</button>
            </div>
        </div>

        </div>

        <div class="line-0">
            <div class="card">
          <img src="../assets/image/reward-spotify.jpg" alt="">
            <div class="descricao">
            <span>Nike</span>
            <h1>20% off</h1>
            <span>Válido em toda a loja</span>
            </div>
             <div class="buttom">
        
                <button>resgatar recompensa</button>
            </div>
        </div>

        <div class="card">
          <img src="../assets/image/reward-cinemark.jpg" alt="">
            <div class="descricao">
            <span>Cinemark</span>
            <h1>Free movie ticket</h1>
            <span>Válido em toda a loja</span>
            </div>
             <div class="buttom">
                
                <button>resgatar recompensa</button>
            </div>
        </div>

        <div class="card">
          <img src="../assets/image/reward-adidas.jpg" alt="">
            <div class="descricao">
        
                <span>Adidas</span>
            <h1>20% off</h1>
            <span>Válido em toda a loja</span>
            
            </div>
            <div class="buttom">
                
                <button>resgatar recompensa</button>
            </div>
        </div>

        </div>
       

    </section>
</body>
</html>