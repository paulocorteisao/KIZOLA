<?php
// Demonstração: ao enviar o formulário, segue para o painel.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Location: dashboard.php');
    exit;
}

$titulo = 'Criar conta — Kizola';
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
          <h1>A sua primeira doação começa aqui.</h1>
          <p>Crie a sua conta gratuita e comece a ganhar pontos enquanto muda vidas.</p>
          <div class="mini-dados"><div><strong>Bronze</strong><small>Nível inicial</small></div><div><strong>Grátis</strong><small>Para sempre</small></div><div><strong>100 pts</strong><small>Bónus de boas-vindas</small></div><div><strong>8+</strong><small>Marcas parceiras</small></div></div>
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
            <h2>Crie a sua conta gratuita</h2>
            <p>Já tem uma conta? <a href="login.php">Iniciar sessão</a></p>
          </div>
          <form action="register.php" method="post" class="formulario">
              <label>Nome completo<input autocomplete="name" placeholder="Alex Morgan" required></label>
              <label>E-mail<input type="email" autocomplete="email" placeholder="voce@exemplo.com" required></label>
              <label>Palavra-passe<input type="password" autocomplete="new-password" placeholder="Pelo menos 6 caracteres" minlength="6" required></label>
              <label>Confirmar palavra-passe<input type="password" autocomplete="new-password" placeholder="Introduza novamente a palavra-passe" minlength="6" required></label>
              <label class="rotulo-caixa"><input type="checkbox" required><span>Aceito os <a href="index.php">Termos de Utilização</a> e a Política de Privacidade.</span></label>
              <button class="botao botao-principal botao-largo" type="submit">Criar conta</button>
          </form>
          <div class="divisor"><span>ou continue com</span></div>
          <div class="linha-social"><a class="botao botao-contorno" href="#social">Google</a><a class="botao botao-contorno" href="#social">Facebook</a></div>
          <p class="nota-social" id="social">O início de sessão social não está disponível nesta demonstração.</p>
          <p class="nota-formulario">Esta demonstração não está ligada a um serviço de autenticação real.</p>
        </div>
      </section>
    </main>
<?php require __DIR__ . '/../partes/footer.php'; ?>
