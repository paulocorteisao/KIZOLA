<!doctype html>
<html lang="pt">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Doe, faça a diferença e ganhe recompensas com a Kizola.">
    <meta name="theme-color" content="#e30613">
    <title>Classificação — Kizola</title>
    <link rel="stylesheet" href="./css/base.css">
    <link rel="stylesheet" href="./css/componentes/icones.css">
    <link rel="stylesheet" href="./css/componentes/marca.css">
    <link rel="stylesheet" href="./css/componentes/botoes.css">
    <link rel="stylesheet" href="./css/componentes/nav.css">
    <link rel="stylesheet" href="./css/componentes/footer.css">
    <link rel="stylesheet" href="./css/componentes/cartoes.css">
    <link rel="stylesheet" href="./css/paginas/classificacao.css">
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
      <div class="contentor-estreito">
        <div class="classificacao-titulo"><span class="bloco-trofeu"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 4h8v6a4 4 0 0 1-8 0zM8 6H4v1a4 4 0 0 0 4 4M16 6h4v1a4 4 0 0 1-4 4M12 14v4M8 20h8"/></svg></span><span class="sobretitulo">CLASSIFICAÇÃO</span><h1>Classificação de doadores</h1><p>Veja quem está a fazer a diferença.</p></div>
        <section class="resumo-posicao"><div><small>A sua posição</small><strong>#9</strong></div><div><small>Os seus pontos</small><strong>1.250</strong></div></section>
        <section class="podio">
          <div class="podio-pessoa lugar-1"><div class="podio-legenda"><span class="podio-avatar"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 4h8v6a4 4 0 0 1-8 0zM8 6H4v1a4 4 0 0 0 4 4M16 6h4v1a4 4 0 0 1-4 4M12 14v4M8 20h8"/></svg></span><strong>Maria Silva</strong><small>5.420 pts</small></div><div class="podio-bloco"><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 4h8v6a4 4 0 0 1-8 0zM8 6H4v1a4 4 0 0 0 4 4M16 6h4v1a4 4 0 0 1-4 4M12 14v4M8 20h8"/></svg></span></div></div>
          <div class="podio-pessoa"><div class="podio-legenda"><span class="podio-avatar">2</span><strong>João Santos</strong><small>4.850 pts</small></div><div class="podio-bloco"><span>2</span></div></div>
          <div class="podio-pessoa lugar-3"><div class="podio-legenda"><span class="podio-avatar">3</span><strong>Ana Costa</strong><small>4.200 pts</small></div><div class="podio-bloco"><span>3</span></div></div>
        </section>
        <section class="painel classificacao-painel">
          <div class="painel-titulo"><div><h2>Classificação completa</h2><p>Classificação actual dos doadores.</p></div></div>
          <div class="classificacao-lista">
            <article class="classificacao-linha"><strong class="posicao-numero"><svg class="icone medalha-ouro" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="15" r="6"/><path d="M8.500 10L5 3h5l2 4 2-4h5l-3.500 7"/></svg><span class="oculto">1.º</span></strong><span class="avatar suave">M</span><div class="lider-nome"><strong>Maria Silva</strong><small>Nível Diamante</small></div><strong class="lider-pontos">5.420 pts</strong></article>
            <article class="classificacao-linha"><strong class="posicao-numero"><svg class="icone medalha-prata" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="15" r="6"/><path d="M8.500 10L5 3h5l2 4 2-4h5l-3.500 7"/></svg><span class="oculto">2.º</span></strong><span class="avatar suave">J</span><div class="lider-nome"><strong>João Santos</strong><small>Nível Ouro</small></div><strong class="lider-pontos">4.850 pts</strong></article>
            <article class="classificacao-linha"><strong class="posicao-numero"><svg class="icone medalha-bronze" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="15" r="6"/><path d="M8.500 10L5 3h5l2 4 2-4h5l-3.500 7"/></svg><span class="oculto">3.º</span></strong><span class="avatar suave">A</span><div class="lider-nome"><strong>Ana Costa</strong><small>Nível Ouro</small></div><strong class="lider-pontos">4.200 pts</strong></article>
            <article class="classificacao-linha"><strong class="posicao-numero">#4</strong><span class="avatar suave">P</span><div class="lider-nome"><strong>Paulo Oliveira</strong><small>Nível Prata</small></div><strong class="lider-pontos">3.750 pts</strong></article>
            <article class="classificacao-linha"><strong class="posicao-numero">#5</strong><span class="avatar suave">C</span><div class="lider-nome"><strong>Carlos Souza</strong><small>Nível Prata</small></div><strong class="lider-pontos">3.200 pts</strong></article>
            <article class="classificacao-linha"><strong class="posicao-numero">#6</strong><span class="avatar suave">F</span><div class="lider-nome"><strong>Fernanda Lima</strong><small>Nível Bronze</small></div><strong class="lider-pontos">2.800 pts</strong></article>
            <article class="classificacao-linha"><strong class="posicao-numero">#7</strong><span class="avatar suave">R</span><div class="lider-nome"><strong>Roberto Alves</strong><small>Nível Bronze</small></div><strong class="lider-pontos">2.500 pts</strong></article>
            <article class="classificacao-linha"><strong class="posicao-numero">#8</strong><span class="avatar suave">J</span><div class="lider-nome"><strong>Juliana Reis</strong><small>Nível Bronze</small></div><strong class="lider-pontos">2.100 pts</strong></article>
            <article class="classificacao-linha utilizador-actual"><strong class="posicao-numero">#9</strong><span class="avatar suave">A</span><div class="lider-nome"><strong>Alex Morgan (você)</strong><small>Nível Prata</small></div><strong class="lider-pontos">1.250 pts</strong></article>
          </div>
        </section>
      </div>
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
