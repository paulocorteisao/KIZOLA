<?php
$titulo = 'Kizola — Doar. Transformar.';
$autenticado = false;
$estilos = [
    'base',
    'componentes/icones',
    'componentes/marca',
    'componentes/botoes',
    'componentes/nav',
    'componentes/footer',
    'paginas/inicio',
    'componentes/cartoes',
];

require __DIR__ . '/../partes/header.php';
?>
    <main>
      <section class="destaque">
        <div class="destaque-grelha">
          <div>
            <span class="destaque-etiqueta">KIZOLA PLATAFORMA DE DOAÇÕES</span>
            <h1>Contribua hoje.<br>Transformar vidas<br>amanhã.</h1>
            <p>Junte-se à crescente comunidade de doadores de Angola. Doe, ganhe pontos,<br>e seja recompensado por fazer a diferença.</p>
            <div class="destaque-botoes">
              <a class="botao botao-claro" href="register.php">Comece a doar</a>
              <a class="botao botao-contorno-claro" href="login.php">Já tenho uma conta</a>
            </div>
          </div>
          <img class="destaque-imagem" src="../image/inicio.jpg" alt="Mãos a segurar moedas e um papel com a frase Make a change">
        </div>
      </section>

      <section class="faixa-dados">
        <div class="contentor grelha-dados">
          <div><strong>R$ 1,25 M</strong><span>Total doado</span></div>
          <div><strong>45k+</strong><span>Pessoas ajudadas</span></div>
          <div><strong>120+</strong><span>Parceiros</span></div>
        </div>
      </section>

      <section class="seccao">
        <div class="contentor">
          <div class="seccao-titulo"><span class="sobretitulo">COMO FUNCIONA</span><h2>Três passos para mudar vidas</h2></div>
          <div class="grelha-passos">
            <article class="cartao-passo"><span class="icone-passo"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13 2v9h9v2h-9v9h-2v-9H2v-2h9V2h2z"/></svg></span><small>01</small><h3>Fazer uma doação</h3><p>Doe dinheiro ou bens. Cada contribuição faz a diferença.</p></article>
            <article class="cartao-passo"><span class="icone-passo"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg></span><small>02</small><h3>Ganhe pontos</h3><p>Cada doação dá pontos Kizola que se acumulam na sua conta.</p></article>
            <article class="cartao-passo"><span class="icone-passo"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v9h14v-9M12 8v13M12 8C9 8 7 7 7 5.5S8 3 9 3c2 0 3 5 3 5zM12 8c3 0 5-1 5-2.500S16 3 15 3c-2 0-3 5-3 5z"/></svg></span><small>03</small><h3>Resgatar recompensas</h3><p>Troque os seus pontos por ofertas exclusivas das marcas parceiras.</p></article>
          </div>
        </div>
      </section>

      <section class="seccao seccao-beneficios">
        <div class="contentor grelha-beneficios">
          <div>
            <span class="sobretitulo">PORQUÊ A KIZOLA</span>
            <h2>Boas acções.<br>Impacto real.</h2>
            <p>Veja como a sua generosidade ajuda comunidades e seja reconhecido por cada gesto.</p>
            <a class="ligacao" href="register.php">Junte-se à comunidade <span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg></span></a>
          </div>
          <ul class="lista-beneficios">
          <li><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12.500l5 5L20 6.500"/></svg></span>Impacto transparente das doações</li>
          <li><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12.500l5 5L20 6.500"/></svg></span>Pontos e recompensas exclusivas Kizola</li>
          <li><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12.500l5 5L20 6.500"/></svg></span>Parcerias com grandes marcas brasileiras</li>
          <li><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12.500l5 5L20 6.500"/></svg></span>Acompanhe o impacto real das suas contribuições</li>
          <li><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12.500l5 5L20 6.500"/></svg></span>Uma comunidade de doadores activos</li>
          <li><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12.500l5 5L20 6.500"/></svg></span>Um certificado digital por cada contribuição</li>
          </ul>
        </div>
      </section>

      <section class="parceiros">
        <div class="contentor">
          <span class="sobretitulo">OS NOSSOS PARCEIROS</span>
          <div class="lista-parceiros">
          <span>Nike</span>
          <span>McDonald's</span>
          <span>Zara</span>
          <span>Spotify</span>
          <span>Cinemark</span>
          <span>Adidas</span>
          <span>Uber</span>
          <span>iFood</span>
          </div>
        </div>
      </section>

      <section class="faixa-convite">
        <div class="contentor">
          <div><span class="sobretitulo sobretitulo-claro">A SUA PRÓXIMA BOA ACÇÃO COMEÇA AQUI</span><h2>Faça a bondade contar.</h2></div>
          <a class="botao botao-claro" href="register.php">Crie a sua conta gratuita <span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg></span></a>
        </div>
      </section>
    </main>
<?php require __DIR__ . '/../partes/footer.php'; ?>
