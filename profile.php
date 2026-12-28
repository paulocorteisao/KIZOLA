<!doctype html>
<html lang="pt">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Doe, faça a diferença e ganhe recompensas com a Kizola.">
    <meta name="theme-color" content="#e30613">
    <title>Perfil — Kizola</title>
    <link rel="stylesheet" href="./css/base.css">
    <link rel="stylesheet" href="./css/componentes/icones.css">
    <link rel="stylesheet" href="./css/componentes/marca.css">
    <link rel="stylesheet" href="./css/componentes/botoes.css">
    <link rel="stylesheet" href="./css/componentes/nav.css">
    <link rel="stylesheet" href="./css/componentes/footer.css">
    <link rel="stylesheet" href="./css/componentes/cartoes.css">
    <link rel="stylesheet" href="./css/componentes/formularios.css">
    <link rel="stylesheet" href="./css/componentes/historico.css">
    <link rel="stylesheet" href="./css/paginas/perfil.css">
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
        <section class="painel perfil-cartao">
          <div class="perfil-capa"></div>
          <div class="perfil-corpo">
            <div class="perfil-pessoa"><span class="perfil-avatar">A</span><div><h1>Alex Morgan</h1><p>alex@example.com</p></div><span class="nivel prata">Prata</span></div>
            <div class="perfil-dados"><div><strong>1.250</strong><small>Pontos</small></div><div><strong>3</strong><small>Doações</small></div><div><strong>R$ 150,00</strong><small>Total doado</small></div></div>
          </div>
        </section>

        <input type="radio" class="oculto" name="separador" id="ver-historico" checked>
        <input type="radio" class="oculto" name="separador" id="ver-definicoes">
        <div class="lista-separadores"><label for="ver-historico">Histórico de doações</label><label for="ver-definicoes">Definições</label></div>

        <section class="painel separador-historico">
          <div class="painel-titulo"><div><h2>Histórico de doações</h2><p>Todas as suas contribuições registadas.</p></div></div>
          <div class="historico-lista">
            <article class="historico-item"><span class="historico-icone verde"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M17 6.500C16 5 14.500 4.500 12 4.500c-3 0-5 1.500-5 3.700 0 5 10 2.600 10 7.600 0 2.200-2 3.700-5 3.700-2.500 0-4.200-.8-5-2.500"/></svg></span><div class="historico-detalhe"><strong>Doação em dinheiro</strong><small>R$ 100,00 · 15/03/2026</small></div><span class="estado concluida">Concluída</span><strong class="historico-pontos">+100 pts</strong></article>
            <article class="historico-item"><span class="historico-icone azul"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 8l-9-5-9 5v8l9 5 9-5zM3 8l9 5 9-5M12 13v8"/></svg></span><div class="historico-detalhe"><strong>Doação de bens</strong><small>Roupa e calçado · 10/03/2026</small></div><span class="estado concluida">Concluída</span><strong class="historico-pontos">+150 pts</strong></article>
            <article class="historico-item"><span class="historico-icone verde"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M17 6.500C16 5 14.500 4.500 12 4.500c-3 0-5 1.500-5 3.700 0 5 10 2.600 10 7.600 0 2.200-2 3.700-5 3.700-2.500 0-4.200-.8-5-2.500"/></svg></span><div class="historico-detalhe"><strong>Doação em dinheiro</strong><small>R$ 50,00 · 05/03/2026</small></div><span class="estado concluida">Concluída</span><strong class="historico-pontos">+50 pts</strong></article>
          </div>
        </section>

        <section class="painel painel-definicoes separador-definicoes">
          <input type="checkbox" class="oculto" id="editar">
          <div class="painel-titulo">
            <div><h2>Definições da conta</h2><p>Faça a gestão dos seus dados pessoais.</p></div>
            <label class="botao botao-contorno botao-pequeno" for="editar"><span class="ao-ver">Editar perfil</span><span class="ao-editar">Cancelar</span></label>
          </div>
          <div class="dados-conta"><span>Nome completo</span><strong>Alex Morgan</strong><span>E-mail</span><strong>alex@example.com</strong></div>
          <form action="profile.html" class="formulario formulario-edicao">
            <label>Nome completo<input value="Alex Morgan" required></label>
            <label>E-mail<input type="email" value="alex@example.com" required></label>
            <button class="botao botao-principal" type="submit">Guardar alterações</button>
          </form>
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
