<!doctype html>
<html lang="pt">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Doe, faça a diferença e ganhe recompensas com a Kizola.">
    <meta name="theme-color" content="#e30613">
    <title>Recompensas — Kizola</title>
    <link rel="stylesheet" href="./css/base.css">
    <link rel="stylesheet" href="./css/componentes/icones.css">
    <link rel="stylesheet" href="./css/componentes/marca.css">
    <link rel="stylesheet" href="./css/componentes/botoes.css">
    <link rel="stylesheet" href="./css/componentes/nav.css">
    <link rel="stylesheet" href="./css/componentes/footer.css">
    <link rel="stylesheet" href="./css/componentes/cartoes.css">
    <link rel="stylesheet" href="./css/componentes/toast.css">
    <link rel="stylesheet" href="./css/paginas/recompensas.css">
  </head>
  <body>
    <header class="cabecalho">
      <input type="checkbox" id="menu" class="oculto menu-caixa" aria-label="Abrir ou fechar o menu">
      <div class="navegacao">
        <a class="marca" href="index.html" aria-label="Página inicial da Kizola">
          <span class="marca-simbolo"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13 2v9h9v2h-9v9h-2v-9H2v-2h9V2h2z"/></svg></span>
          <span class="marca-texto"><strong>Kizola</strong><small>DOAR · TRANSFORMAR</small></span>
        </a>
        <nav class="menu-principal">
          <a href="dashboard.html">Painel</a>
          <a href="donate-money.html">Doar</a>
          <a href="rewards.html">Recompensas</a>
          <a href="ranking.html">Classificação</a>
          <span class="pontos-topo"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 1.250 pts</span>
          <a class="avatar-perfil" href="profile.html" aria-label="Perfil">A</a>
          <a class="botao-icone" href="index.html" title="Terminar sessão" aria-label="Terminar sessão"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4H5v16h4M15 8l4 4-4 4M19 12H9"/></svg></a>
        </nav>
        <label for="menu" class="menu-botao" aria-hidden="true"><span class="icone-abrir"><svg class="icone icone-menu" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></span><span class="icone-fechar"><svg class="icone icone-fechar" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></span></label>
      </div>
      <nav class="menu-telemovel">
        <div class="utilizador-telemovel"><span class="avatar">A</span><div><strong>Alex Morgan</strong><small>1.250 pontos</small></div></div>
        <a href="dashboard.html">Painel</a>
        <a href="donate-money.html">Fazer uma doação</a>
        <a href="rewards.html">Recompensas</a>
        <a href="ranking.html">Classificação</a>
        <a href="profile.html">Perfil</a>
        <a class="sair-telemovel" href="index.html">Terminar sessão</a>
      </nav>
    </header>

    <main class="pagina">
      <div class="contentor contentor-pagina pagina-recompensas">
        <div class="pagina-titulo titulo-recompensas">
          <div><span class="sobretitulo">RECOMPENSAS KIZOLA</span><h1>Loja de recompensas</h1><p>Troque os seus pontos por descontos e benefícios exclusivos.</p></div>
          <div class="saldo-pontos"><small>Os seus pontos</small><strong><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 1.250</strong></div>
        </div>
        <div class="lista-filtros" role="group" aria-label="Filtrar por loja">
          <input type="radio" class="oculto" name="loja" id="filtro-todas" checked><label for="filtro-todas">Todas</label>
          <input type="radio" class="oculto" name="loja" id="filtro-nike"><label for="filtro-nike">Nike</label>
          <input type="radio" class="oculto" name="loja" id="filtro-mcdonalds"><label for="filtro-mcdonalds">McDonald's</label>
          <input type="radio" class="oculto" name="loja" id="filtro-zara"><label for="filtro-zara">Zara</label>
          <input type="radio" class="oculto" name="loja" id="filtro-spotify"><label for="filtro-spotify">Spotify</label>
          <input type="radio" class="oculto" name="loja" id="filtro-cinemark"><label for="filtro-cinemark">Cinemark</label>
          <input type="radio" class="oculto" name="loja" id="filtro-adidas"><label for="filtro-adidas">Adidas</label>
        </div>
        <div class="grelha-recompensas">
          <article class="recompensa nike">
            <div class="recompensa-imagem"><img src="./image/reward-nike.jpg" alt="Oferta Nike"><span>20%</span></div>
            <div class="recompensa-conteudo"><small>Nike</small><h2>20% de desconto</h2><p>Válido em toda a loja</p>
              <div class="recompensa-rodape"><strong><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 500 pts</strong></div>
              <a class="botao botao-principal botao-largo" href="#resgatar-nike">Resgatar recompensa</a>
            </div>
          </article>
          <article class="recompensa mcdonalds">
            <div class="recompensa-imagem"><img src="./image/reward-mcdonalds.jpg" alt="Oferta McDonald's"><span>Grátis</span></div>
            <div class="recompensa-conteudo"><small>McDonald's</small><h2>Big Mac grátis</h2><p>Resgate o seu Big Mac</p>
              <div class="recompensa-rodape"><strong><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 300 pts</strong></div>
              <a class="botao botao-principal botao-largo" href="#resgatar-mcdonalds">Resgatar recompensa</a>
            </div>
          </article>
          <article class="recompensa zara">
            <div class="recompensa-imagem"><img src="./image/reward-zara.jpg" alt="Oferta Zara"><span>15%</span></div>
            <div class="recompensa-conteudo"><small>Zara</small><h2>15% de desconto</h2><p>Em compras acima de R$ 200</p>
              <div class="recompensa-rodape"><strong><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 400 pts</strong></div>
              <a class="botao botao-principal botao-largo" href="#resgatar-zara">Resgatar recompensa</a>
            </div>
          </article>
          <article class="recompensa spotify">
            <div class="recompensa-imagem"><img src="./image/reward-spotify.jpg" alt="Oferta Spotify"><span>2 meses</span></div>
            <div class="recompensa-conteudo"><small>Spotify</small><h2>2 meses grátis</h2><p>Spotify Premium</p>
              <div class="recompensa-rodape"><strong><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 600 pts</strong></div>
              <a class="botao botao-principal botao-largo" href="#resgatar-spotify">Resgatar recompensa</a>
            </div>
          </article>
          <article class="recompensa cinemark">
            <div class="recompensa-imagem"><img src="./image/reward-cinemark.jpg" alt="Oferta Cinemark"><span>Grátis</span></div>
            <div class="recompensa-conteudo"><small>Cinemark</small><h2>Bilhete de cinema grátis</h2><p>Válido de segunda a quinta-feira</p>
              <div class="recompensa-rodape"><strong><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 350 pts</strong></div>
              <a class="botao botao-principal botao-largo" href="#resgatar-cinemark">Resgatar recompensa</a>
            </div>
          </article>
          <article class="recompensa adidas">
            <div class="recompensa-imagem"><img src="./image/reward-adidas.jpg" alt="Oferta Adidas"><span>25%</span></div>
            <div class="recompensa-conteudo"><small>Adidas</small><h2>25% de desconto</h2><p>Em toda a colecção</p>
              <div class="recompensa-rodape"><strong><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 550 pts</strong></div>
              <a class="botao botao-principal botao-largo" href="#resgatar-adidas">Resgatar recompensa</a>
            </div>
          </article>
        </div>
        <div class="faixa-informacao"><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v9h14v-9M12 8v13M12 8C9 8 7 7 7 5.5S8 3 9 3c2 0 3 5 3 5zM12 8c3 0 5-1 5-2.500S16 3 15 3c-2 0-3 5-3 5z"/></svg></span><div><strong>Continue a fazer a diferença</strong><p>Cada doação dá pontos que pode trocar por recompensas dos nossos parceiros.</p></div></div>
      </div>

      <div class="janela" id="resgatar-nike">
        <a class="janela-fundo" href="#fechado" aria-label="Fechar"></a>
        <div class="janela-confirmacao" role="dialog" aria-modal="true">
          <a class="janela-fechar" href="#fechado" aria-label="Fechar"><svg class="icone icone-fechar" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></a>
          <span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v9h14v-9M12 8v13M12 8C9 8 7 7 7 5.5S8 3 9 3c2 0 3 5 3 5zM12 8c3 0 5-1 5-2.500S16 3 15 3c-2 0-3 5-3 5z"/></svg></span><h2>Resgatar 20% de desconto?</h2><p>Nike · Vai usar 500 pontos.</p>
          <div class="janela-botoes"><a class="botao botao-contorno" href="#fechado">Cancelar</a><a class="botao botao-principal" href="#resgatada-nike">Confirmar resgate</a></div>
        </div>
      </div>
      <p class="mensagem mensagem-alvo" id="resgatada-nike" role="status">20% de desconto: resgate efectuado!</p>
      <div class="janela" id="resgatar-mcdonalds">
        <a class="janela-fundo" href="#fechado" aria-label="Fechar"></a>
        <div class="janela-confirmacao" role="dialog" aria-modal="true">
          <a class="janela-fechar" href="#fechado" aria-label="Fechar"><svg class="icone icone-fechar" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></a>
          <span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v9h14v-9M12 8v13M12 8C9 8 7 7 7 5.5S8 3 9 3c2 0 3 5 3 5zM12 8c3 0 5-1 5-2.500S16 3 15 3c-2 0-3 5-3 5z"/></svg></span><h2>Resgatar Big Mac grátis?</h2><p>McDonald's · Vai usar 300 pontos.</p>
          <div class="janela-botoes"><a class="botao botao-contorno" href="#fechado">Cancelar</a><a class="botao botao-principal" href="#resgatada-mcdonalds">Confirmar resgate</a></div>
        </div>
      </div>
      <p class="mensagem mensagem-alvo" id="resgatada-mcdonalds" role="status">Big Mac grátis: resgate efectuado!</p>
      <div class="janela" id="resgatar-zara">
        <a class="janela-fundo" href="#fechado" aria-label="Fechar"></a>
        <div class="janela-confirmacao" role="dialog" aria-modal="true">
          <a class="janela-fechar" href="#fechado" aria-label="Fechar"><svg class="icone icone-fechar" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></a>
          <span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v9h14v-9M12 8v13M12 8C9 8 7 7 7 5.5S8 3 9 3c2 0 3 5 3 5zM12 8c3 0 5-1 5-2.500S16 3 15 3c-2 0-3 5-3 5z"/></svg></span><h2>Resgatar 15% de desconto?</h2><p>Zara · Vai usar 400 pontos.</p>
          <div class="janela-botoes"><a class="botao botao-contorno" href="#fechado">Cancelar</a><a class="botao botao-principal" href="#resgatada-zara">Confirmar resgate</a></div>
        </div>
      </div>
      <p class="mensagem mensagem-alvo" id="resgatada-zara" role="status">15% de desconto: resgate efectuado!</p>
      <div class="janela" id="resgatar-spotify">
        <a class="janela-fundo" href="#fechado" aria-label="Fechar"></a>
        <div class="janela-confirmacao" role="dialog" aria-modal="true">
          <a class="janela-fechar" href="#fechado" aria-label="Fechar"><svg class="icone icone-fechar" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></a>
          <span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v9h14v-9M12 8v13M12 8C9 8 7 7 7 5.5S8 3 9 3c2 0 3 5 3 5zM12 8c3 0 5-1 5-2.500S16 3 15 3c-2 0-3 5-3 5z"/></svg></span><h2>Resgatar 2 meses grátis?</h2><p>Spotify · Vai usar 600 pontos.</p>
          <div class="janela-botoes"><a class="botao botao-contorno" href="#fechado">Cancelar</a><a class="botao botao-principal" href="#resgatada-spotify">Confirmar resgate</a></div>
        </div>
      </div>
      <p class="mensagem mensagem-alvo" id="resgatada-spotify" role="status">2 meses grátis: resgate efectuado!</p>
      <div class="janela" id="resgatar-cinemark">
        <a class="janela-fundo" href="#fechado" aria-label="Fechar"></a>
        <div class="janela-confirmacao" role="dialog" aria-modal="true">
          <a class="janela-fechar" href="#fechado" aria-label="Fechar"><svg class="icone icone-fechar" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></a>
          <span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v9h14v-9M12 8v13M12 8C9 8 7 7 7 5.5S8 3 9 3c2 0 3 5 3 5zM12 8c3 0 5-1 5-2.500S16 3 15 3c-2 0-3 5-3 5z"/></svg></span><h2>Resgatar Bilhete de cinema grátis?</h2><p>Cinemark · Vai usar 350 pontos.</p>
          <div class="janela-botoes"><a class="botao botao-contorno" href="#fechado">Cancelar</a><a class="botao botao-principal" href="#resgatada-cinemark">Confirmar resgate</a></div>
        </div>
      </div>
      <p class="mensagem mensagem-alvo" id="resgatada-cinemark" role="status">Bilhete de cinema grátis: resgate efectuado!</p>
      <div class="janela" id="resgatar-adidas">
        <a class="janela-fundo" href="#fechado" aria-label="Fechar"></a>
        <div class="janela-confirmacao" role="dialog" aria-modal="true">
          <a class="janela-fechar" href="#fechado" aria-label="Fechar"><svg class="icone icone-fechar" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></a>
          <span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v9h14v-9M12 8v13M12 8C9 8 7 7 7 5.5S8 3 9 3c2 0 3 5 3 5zM12 8c3 0 5-1 5-2.500S16 3 15 3c-2 0-3 5-3 5z"/></svg></span><h2>Resgatar 25% de desconto?</h2><p>Adidas · Vai usar 550 pontos.</p>
          <div class="janela-botoes"><a class="botao botao-contorno" href="#fechado">Cancelar</a><a class="botao botao-principal" href="#resgatada-adidas">Confirmar resgate</a></div>
        </div>
      </div>
      <p class="mensagem mensagem-alvo" id="resgatada-adidas" role="status">25% de desconto: resgate efectuado!</p>
    </main>

    <footer class="rodape">
      <div class="rodape-conteudo">
        <a class="marca" href="index.html" aria-label="Página inicial da Kizola">
          <span class="marca-simbolo"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13 2v9h9v2h-9v9h-2v-9H2v-2h9V2h2z"/></svg></span>
          <span class="marca-texto"><strong>Kizola</strong><small>DOAR · TRANSFORMAR</small></span>
        </a>
        <p>Doar é uma forma simples de mudar vidas.</p>
        <span>© 2026 Kizola. Feito com carinho.</span>
      </div>
    </footer>
  </body>
</html>
