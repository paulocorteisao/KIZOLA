<?php
// Demonstração: ao enviar o formulário, segue para o painel.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Location: processar_login.php');
    exit;
}

$titulo = 'Iniciar sessão — Kizola';
$autenticado = false;
$estilos = [
    'base',
    'componentes/icones',
    'componentes/marca',
    'componentes/botoes',
    'componentes/nav',
    'componentes/footer',
    'componentes/formularios',
    'paginas/autenticacao',
];

require __DIR__ . '/../partes/header.php';
?>
    <main class="autenticacao">
      <aside class="autenticacao-lateral">
        <a class="marca marca-clara" href="index.php" aria-label="Página inicial da Kizola">
          <span class="marca-simbolo"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13 2v9h9v2h-9v9h-2v-9H2v-2h9V2h2z"/></svg></span>
          <span class="marca-texto"><strong>Kizola</strong></span>
        </a>
        <div>
          <h1>Cada doação deixa uma marca no mundo.</h1>
          <p>Inicie sessão e continue a fazer a diferença. Os seus pontos e o seu impacto esperam por si.</p>
          <blockquote><strong>“O sistema de pontos motivou-me a doar mais.”</strong><small>Maria S. — Doadora Ouro</small></blockquote>
        </div>
        <small class="nota-lateral">Ao continuar, aceita os Termos de Utilização da Kizola.</small>
      </aside>
      <section class="autenticacao-principal">
        <div class="autenticacao-formulario">
          <a class="marca" href="index.php" aria-label="Página inicial da Kizola">
          <span class="marca-simbolo"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13 2v9h9v2h-9v9h-2v-9H2v-2h9V2h2z"/></svg></span>
          <span class="marca-texto"><strong>Kizola</strong><small>DOAR · TRANSFORMAR</small></span>
        </a>
          <div class="autenticacao-titulo">
            <h2>Bem-vindo de volta</h2>
            <p>É novo na Kizola? <a href="register.php">Registe-se gratuitamente</a></p>
          </div>
          <form action="../../Back-end/config/processar_login.php" method="post" class="formulario">
              <label>E-mail<input type="email"  name ="email" placeholder="voce@exemplo.com" required></label>
              <label>Palavra-passe<input type="password"  name ="senha"  placeholder="Introduza a palavra-passe" required></label>
              <label class="rotulo-caixa"><input type="checkbox"><span>Lembrar-me</span></label>
              <button class="botao botao-principal botao-largo" type="submit">Iniciar sessão</button>
          </form>
          <div class="divisor"><span>ou continue com</span></div>
          <div class="linha-social"><a class="botao botao-contorno" href="#social">Google</a><a class="botao botao-contorno" href="#social">Facebook</a></div>
          <p class="nota-social" id="social">O início de sessão social não está disponível nesta demonstração.</p>
          <p class="nota-formulario">Esta demonstração não está ligada a um serviço de autenticação real.</p>
        </div>
      </section>
    </main>
<?php require __DIR__ . '/../partes/footer.php'; ?>
