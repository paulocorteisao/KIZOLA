<?php
$titulo = 'Perfil — Kizola';
$autenticado = true;
$estilos = [
    'base',
    'componentes/icones',
    'componentes/marca',
    'componentes/botoes',
    'componentes/nav',
    'componentes/footer',
    'componentes/cartoes',
    'componentes/formularios',
    'componentes/historico',
    'paginas/perfil',
];

require __DIR__ . '/../partes/header.php';
?>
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
          <?php require __DIR__ . '/../partes/historico.php'; ?>

        </section>

        <section class="painel painel-definicoes separador-definicoes">
          <input type="checkbox" class="oculto" id="editar">
          <div class="painel-titulo">
            <div><h2>Definições da conta</h2><p>Faça a gestão dos seus dados pessoais.</p></div>
            <label class="botao botao-contorno botao-pequeno" for="editar"><span class="ao-ver">Editar perfil</span><span class="ao-editar">Cancelar</span></label>
          </div>
          <div class="dados-conta"><span>Nome completo</span><strong>Alex Morgan</strong><span>E-mail</span><strong>alex@example.com</strong></div>
          <form action="profile.php" class="formulario formulario-edicao">
            <label>Nome completo<input value="Alex Morgan" required></label>
            <label>E-mail<input type="email" value="alex@example.com" required></label>
            <button class="botao botao-principal" type="submit">Guardar alterações</button>
          </form>
        </section>
      </div>
    </main>
<?php require __DIR__ . '/../partes/footer.php'; ?>
