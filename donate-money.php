<!doctype html>
<html lang="pt">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Doe, faça a diferença e ganhe recompensas com a Kizola.">
    <meta name="theme-color" content="#e30613">
    <title>Doar dinheiro — Kizola</title>
    <link rel="stylesheet" href="./css/base.css">
    <link rel="stylesheet" href="./css/componentes/icones.css">
    <link rel="stylesheet" href="./css/componentes/marca.css">
    <link rel="stylesheet" href="./css/componentes/botoes.css">
    <link rel="stylesheet" href="./css/componentes/nav.css">
    <link rel="stylesheet" href="./css/componentes/footer.css">
    <link rel="stylesheet" href="./css/componentes/cartoes.css">
    <link rel="stylesheet" href="./css/componentes/formularios.css">
    <link rel="stylesheet" href="./css/componentes/doacao.css">
    <link rel="stylesheet" href="./css/componentes/sucesso.css">
    <link rel="stylesheet" href="./css/paginas/doar-dinheiro.css">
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
      <form class="fluxo dinheiro">
        <div class="contentor-estreito fluxo-passos">
          <a class="voltar voltar-inicial" href="dashboard.html"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12H4M10 6l-6 6 6 6"/></svg> Voltar</a>
          <a class="voltar voltar-passo" href="#valor"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12H4M10 6l-6 6 6 6"/></svg> Voltar</a>
          <section class="painel painel-doacao">
            <div class="painel-titulo passo-1"><span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M17 6.500C16 5 14.500 4.500 12 4.500c-3 0-5 1.500-5 3.700 0 5 10 2.600 10 7.600 0 2.200-2 3.700-5 3.700-2.500 0-4.200-.8-5-2.500"/></svg></span><div><h1>Fazer uma doação em dinheiro</h1><p>Escolha o valor da doação e ganhe pontos.</p></div></div>
            <div class="painel-titulo passo-2"><span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg></span><div><h1>Confirme o pagamento</h1><p>Escolha como pagar a sua doação.</p></div></div>

            <div class="passo-corpo passo-1" id="valor">
              <fieldset>
                <legend>Valor da doação</legend>
                <div class="grelha-valores">
                <label class="opcao-valor"><input type="radio" class="oculto" name="valor" id="valor-20"><strong>R$ 20,00</strong><small>+20 pontos</small></label>
                <label class="opcao-valor"><input type="radio" class="oculto" name="valor" id="valor-50" checked><strong>R$ 50,00</strong><small>+50 pontos</small></label>
                <label class="opcao-valor"><input type="radio" class="oculto" name="valor" id="valor-100"><strong>R$ 100,00</strong><small>+100 pontos</small></label>
                <label class="opcao-valor"><input type="radio" class="oculto" name="valor" id="valor-200"><strong>R$ 200,00</strong><small>+200 pontos</small></label>
                </div>
                <label class="opcao-valor opcao-outro-valor"><input type="radio" class="oculto" name="valor" id="outro-valor"><strong>Outro valor</strong></label>
                <label class="campo-valor">Valor em reais (mínimo 5)<input id="valor-escolhido" type="number" min="5" step="0.01" placeholder="5.00" required></label>
              </fieldset>
              <div class="nota-linha"><span>Pontos que vai ganhar</span><strong class="para-20"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 20 pontos</strong><strong class="para-50"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 50 pontos</strong><strong class="para-100"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 100 pontos</strong><strong class="para-200"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 200 pontos</strong><strong class="para-outro-valor"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 1 ponto por cada R$ 1</strong></div>
              <a class="botao botao-principal botao-largo continuar" href="#pagamento">Continuar para o pagamento <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg></a>
            </div>

            <div class="passo-corpo passo-2" id="pagamento">
              <fieldset>
                <legend>Método de pagamento</legend>
                <div class="opcoes-pagamento">
                <label class="opcao-pagamento"><input type="radio" name="pagamento" checked><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg></span><strong>Cartão de crédito ou débito</strong></label>
                <label class="opcao-pagamento"><input type="radio" name="pagamento"><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l10 10-10 10L2 12zM7 7l5 5 5-5M7 17l5-5 5 5"/></svg></span><strong>PIX</strong></label>
                <label class="opcao-pagamento"><input type="radio" name="pagamento"><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5v14M7 5v14M10 5v14M14 5v14M17 5v14M21 5v14"/></svg></span><strong>Boleto bancário</strong></label>
                </div>
              </fieldset>
              <div class="nota-linha"><span>Total da doação</span><strong class="para-20">R$ 20,00</strong><strong class="para-50">R$ 50,00</strong><strong class="para-100">R$ 100,00</strong><strong class="para-200">R$ 200,00</strong><strong class="para-outro-valor">O valor que indicou</strong></div>
              <p class="nota-demo">Apenas demonstração — nenhum pagamento será processado.</p>
              <a class="botao botao-principal botao-largo" href="#sucesso">Confirmar doação</a>
            </div>
          </section>
        </div>

        <section class="cartao-sucesso" id="sucesso">
          <span class="icone-sucesso"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12.500l5 5L20 6.500"/></svg></span>
          <h1>Doação concluída!</h1>
          <p>Obrigado por fazer a diferença. A sua doação está a ajudar quem mais precisa.</p>
          <div class="pontos-recebidos"><small>Ganhou</small><strong class="para-20"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 20 pontos</strong><strong class="para-50"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 50 pontos</strong><strong class="para-100"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 100 pontos</strong><strong class="para-200"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 200 pontos</strong><strong class="para-outro-valor"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 1 ponto por cada R$ 1</strong></div>
          <a class="botao botao-principal botao-largo" href="dashboard.html">Voltar ao painel</a>
          <a class="botao botao-contorno botao-largo" href="donate-money.html">Fazer outra doação</a>
        </section>
      </form>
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
