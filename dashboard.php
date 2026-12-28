<!doctype html>
<html lang="pt">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Doe, faça a diferença e ganhe recompensas com a Kizola.">
    <meta name="theme-color" content="#e30613">
    <title>Painel — Kizola</title>
    <link rel="stylesheet" href="./css/base.css">
    <link rel="stylesheet" href="./css/componentes/icones.css">
    <link rel="stylesheet" href="./css/componentes/marca.css">
    <link rel="stylesheet" href="./css/componentes/botoes.css">
    <link rel="stylesheet" href="./css/componentes/nav.css">
    <link rel="stylesheet" href="./css/componentes/footer.css">
    <link rel="stylesheet" href="./css/componentes/cartoes.css">
    <link rel="stylesheet" href="./css/componentes/historico.css">
    <link rel="stylesheet" href="./css/paginas/painel.css">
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
      <div class="contentor contentor-pagina">
        <div class="pagina-titulo">
          <div><span class="sobretitulo">A SUA CONTA KIZOLA</span><h1>Olá, Alex</h1><p>É bom tê-lo por cá.</p></div>
          <span class="nivel prata">Nível Prata</span>
        </div>
        <div class="grelha-painel">
          <section class="cartao-pontos">
            <div class="cartao-pontos-topo"><div><span>Os seus pontos Kizola</span><strong>1.250</strong></div><span class="icone-trofeu"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 4h8v6a4 4 0 0 1-8 0zM8 6H4v1a4 4 0 0 0 4 4M16 6h4v1a4 4 0 0 1-4 4M12 14v4M8 20h8"/></svg></span></div>
            <div class="progresso-texto"><span>Progresso para Ouro</span><span>1.250 / 3.000 pts</span></div>
            <div class="progresso-barra"><span style="width: 41.7%"></span></div>
            <small>Faltam 1.750 pontos para Ouro</small>
          </section>
          <div class="pilha-dados">
            <article class="cartao-dado"><span class="icone-dado"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v16M4 12h16"/></svg></span><div><small>Total de doações</small><strong>3</strong></div></article>
            <article class="cartao-dado"><span class="icone-dado"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 17l6-6 4 4 8-8M15 7h6v6"/></svg></span><div><small>Pontos ganhos</small><strong>1.250</strong></div></article>
            <a class="cartao-dado" href="ranking.html"><span class="icone-dado"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 4h8v6a4 4 0 0 1-8 0zM8 6H4v1a4 4 0 0 0 4 4M16 6h4v1a4 4 0 0 1-4 4M12 14v4M8 20h8"/></svg></span><div><small>Nível actual</small><strong>Prata</strong></div><span class="seta"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg></span></a>
          </div>
        </div>
        <section class="seccao-conteudo">
          <div class="linha-titulo"><h2>Acções rápidas</h2></div>
          <div class="grelha-accoes">
            <a class="cartao-accao" href="donate-money.html"><span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M17 6.500C16 5 14.500 4.500 12 4.500c-3 0-5 1.500-5 3.700 0 5 10 2.600 10 7.600 0 2.200-2 3.700-5 3.700-2.500 0-4.200-.8-5-2.500"/></svg></span><h3>Doar dinheiro</h3><p>Contribua com dinheiro e ganhe pontos.</p><strong>Doar agora <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg></strong></a>
            <a class="cartao-accao" href="donate-physical.html"><span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 8l-9-5-9 5v8l9 5 9-5zM3 8l9 5 9-5M12 13v8"/></svg></span><h3>Agendar recolha</h3><p>Combine a recolha de bens.</p><strong>Agendar <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg></strong></a>
            <a class="cartao-accao" href="rewards.html"><span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v9h14v-9M12 8v13M12 8C9 8 7 7 7 5.5S8 3 9 3c2 0 3 5 3 5zM12 8c3 0 5-1 5-2.500S16 3 15 3c-2 0-3 5-3 5z"/></svg></span><h3>Resgatar recompensas</h3><p>Troque pontos por ofertas dos parceiros.</p><strong>Ver recompensas <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg></strong></a>
          </div>
        </section>
        <section class="seccao-conteudo">
          <div class="linha-titulo"><h2>Doações recentes</h2><a class="ligacao" href="profile.html">Ver tudo <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg></a></div>
          <div class="painel">
          <div class="historico-lista">
            <article class="historico-item"><span class="historico-icone verde"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M17 6.500C16 5 14.500 4.500 12 4.500c-3 0-5 1.500-5 3.700 0 5 10 2.600 10 7.600 0 2.200-2 3.700-5 3.700-2.500 0-4.200-.8-5-2.500"/></svg></span><div class="historico-detalhe"><strong>Doação em dinheiro</strong><small>R$ 100,00 · 15/03/2026</small></div><span class="estado concluida">Concluída</span><strong class="historico-pontos">+100 pts</strong></article>
            <article class="historico-item"><span class="historico-icone azul"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 8l-9-5-9 5v8l9 5 9-5zM3 8l9 5 9-5M12 13v8"/></svg></span><div class="historico-detalhe"><strong>Doação de bens</strong><small>Roupa e calçado · 10/03/2026</small></div><span class="estado concluida">Concluída</span><strong class="historico-pontos">+150 pts</strong></article>
            <article class="historico-item"><span class="historico-icone verde"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M17 6.500C16 5 14.500 4.500 12 4.500c-3 0-5 1.500-5 3.700 0 5 10 2.600 10 7.600 0 2.200-2 3.700-5 3.700-2.500 0-4.200-.8-5-2.500"/></svg></span><div class="historico-detalhe"><strong>Doação em dinheiro</strong><small>R$ 50,00 · 05/03/2026</small></div><span class="estado concluida">Concluída</span><strong class="historico-pontos">+50 pts</strong></article>
          </div>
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
