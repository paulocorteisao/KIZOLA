<?php
$titulo = 'Painel — Kizola';
$autenticado = true;
$estilos = [
    'base',
    'componentes/icones',
    'componentes/marca',
    'componentes/botoes',
    'componentes/nav',
    'componentes/footer',
    'componentes/cartoes',
    'componentes/historico',
    'paginas/painel',
];

require __DIR__ . '/../partes/header.php';
?>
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
            <a class="cartao-dado" href="ranking.php"><span class="icone-dado"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 4h8v6a4 4 0 0 1-8 0zM8 6H4v1a4 4 0 0 0 4 4M16 6h4v1a4 4 0 0 1-4 4M12 14v4M8 20h8"/></svg></span><div><small>Nível actual</small><strong>Prata</strong></div><span class="seta"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg></span></a>
          </div>
        </div>
        <section class="seccao-conteudo">
          <div class="linha-titulo"><h2>Acções rápidas</h2></div>
          <div class="grelha-accoes">
            <a class="cartao-accao" href="donate-money.php"><span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M17 6.500C16 5 14.500 4.500 12 4.500c-3 0-5 1.500-5 3.700 0 5 10 2.600 10 7.600 0 2.200-2 3.700-5 3.700-2.500 0-4.200-.8-5-2.500"/></svg></span><h3>Doar dinheiro</h3><p>Contribua com dinheiro e ganhe pontos.</p><strong>Doar agora <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg></strong></a>
            <a class="cartao-accao" href="donate-physical.php"><span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 8l-9-5-9 5v8l9 5 9-5zM3 8l9 5 9-5M12 13v8"/></svg></span><h3>Agendar recolha</h3><p>Combine a recolha de bens.</p><strong>Agendar <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg></strong></a>
            <a class="cartao-accao" href="rewards.php"><span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v9h14v-9M12 8v13M12 8C9 8 7 7 7 5.5S8 3 9 3c2 0 3 5 3 5zM12 8c3 0 5-1 5-2.500S16 3 15 3c-2 0-3 5-3 5z"/></svg></span><h3>Resgatar recompensas</h3><p>Troque pontos por ofertas dos parceiros.</p><strong>Ver recompensas <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg></strong></a>
          </div>
        </section>
        <section class="seccao-conteudo">
          <div class="linha-titulo"><h2>Doações recentes</h2><a class="ligacao" href="profile.php">Ver tudo <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg></a></div>
          <div class="painel">
          <?php require __DIR__ . '/../partes/historico.php'; ?>

          </div>
        </section>
      </div>
    </main>
<?php require __DIR__ . '/../partes/footer.php'; ?>
