<!doctype html>
<html lang="pt">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Doe, faça a diferença e ganhe recompensas com a Kizola.">
    <meta name="theme-color" content="#e30613">
    <title>Criar conta — Kizola</title>
    <link rel="stylesheet" href="./css/base.css">
    <link rel="stylesheet" href="./css/componentes/icones.css">
    <link rel="stylesheet" href="./css/componentes/marca.css">
    <link rel="stylesheet" href="./css/componentes/botoes.css">
    <link rel="stylesheet" href="./css/componentes/nav.css">
    <link rel="stylesheet" href="./css/componentes/footer.css">
    <link rel="stylesheet" href="./css/componentes/formularios.css">
    <link rel="stylesheet" href="./css/paginas/autenticacao.css">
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
          <a class="botao botao-simples" href="login.html">Iniciar sessão</a>
          <a class="botao botao-principal botao-pequeno" href="register.html">Criar conta</a>
        </nav>
        <label for="menu" class="menu-botao" aria-hidden="true"><span class="icone-abrir"><svg class="icone icone-menu" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></span><span class="icone-fechar"><svg class="icone icone-fechar" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></span></label>
      </div>
      <nav class="menu-telemovel">
        <a href="login.html">Iniciar sessão</a>
        <a href="register.html">Criar conta</a>
      </nav>
    </header>

    <main class="autenticacao">
      <aside class="autenticacao-lateral">
        <a class="marca marca-clara" href="index.html" aria-label="Página inicial da Kizola">
          <span class="marca-simbolo"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13 2v9h9v2h-9v9h-2v-9H2v-2h9V2h2z"/></svg></span>
          <span class="marca-texto"><strong>Kizola</strong></span>
        </a>
        <div>
          <h1>A sua primeira doação começa aqui.</h1>
          <p>Crie a sua conta gratuita e comece a ganhar pontos enquanto muda vidas.</p>
          <div class="mini-dados"><div><strong>Bronze</strong><small>Nível inicial</small></div><div><strong>Grátis</strong><small>Para sempre</small></div><div><strong>100 pts</strong><small>Bónus de boas-vindas</small></div><div><strong>8+</strong><small>Marcas parceiras</small></div></div>
        </div>
        <small class="nota-lateral">Ao continuar, aceita os Termos de Utilização da Kizola.</small>
      </aside>
      <section class="autenticacao-principal">
        <div class="autenticacao-formulario">
          <a class="marca" href="index.html" aria-label="Página inicial da Kizola">
          <span class="marca-simbolo"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13 2v9h9v2h-9v9h-2v-9H2v-2h9V2h2z"/></svg></span>
          <span class="marca-texto"><strong>Kizola</strong><small>DOAR · TRANSFORMAR</small></span>
        </a>
          <div class="autenticacao-titulo">
            <h2>Crie a sua conta gratuita</h2>
            <p>Já tem uma conta? <a href="login.html">Iniciar sessão</a></p>
          </div>
          <form action="dashboard.html" class="formulario">
              <label>Nome completo<input autocomplete="name" placeholder="Alex Morgan" required></label>
              <label>E-mail<input type="email" autocomplete="email" placeholder="voce@exemplo.com" required></label>
              <label>Palavra-passe<input type="password" autocomplete="new-password" placeholder="Pelo menos 6 caracteres" minlength="6" required></label>
              <label>Confirmar palavra-passe<input type="password" autocomplete="new-password" placeholder="Introduza novamente a palavra-passe" minlength="6" required></label>
              <label class="rotulo-caixa"><input type="checkbox" required><span>Aceito os <a href="index.html">Termos de Utilização</a> e a Política de Privacidade.</span></label>
              <button class="botao botao-principal botao-largo" type="submit">Criar conta</button>
          </form>
          <div class="divisor"><span>ou continue com</span></div>
          <div class="linha-social"><a class="botao botao-contorno" href="#social">Google</a><a class="botao botao-contorno" href="#social">Facebook</a></div>
          <p class="nota-social" id="social">O início de sessão social não está disponível nesta demonstração.</p>
          <p class="nota-formulario">Esta demonstração não está ligada a um serviço de autenticação real.</p>
        </div>
      </section>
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
