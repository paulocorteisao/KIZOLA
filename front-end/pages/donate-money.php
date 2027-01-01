<?php
$titulo = 'Doar dinheiro — Kizola';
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
    'componentes/doacao',
    'componentes/sucesso',
    'paginas/doar-dinheiro',
];

require __DIR__ . '/../partes/header.php';
?>
    <main class="pagina">
      <form class="fluxo dinheiro">
        <div class="contentor-estreito fluxo-passos">
          <a class="voltar voltar-inicial" href="dashboard.php"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12H4M10 6l-6 6 6 6"/></svg> Voltar</a>
          <a class="voltar voltar-passo" href="#valor"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12H4M10 6l-6 6 6 6"/></svg> Voltar</a>
          <section class="painel painel-doacao">
            <div class="painel-titulo passo-1"><span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M17 6.500C16 5 14.500 4.500 12 4.500c-3 0-5 1.500-5 3.700 0 5 10 2.600 10 7.600 0 2.200-2 3.700-5 3.700-2.500 0-4.200-.8-5-2.500"/></svg></span><div><h1>Fazer uma doação em dinheiro</h1><p>Escolha o valor da doação e ganhe pontos.</p></div></div>
            <div class="painel-titulo passo-2"><span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg></span><div><h1>Confirme o pagamento</h1><p>Escolha como pagar a sua doação.</p></div></div>

            <div class="passo-corpo passo-1" id="valor">
              <fieldset>
                <legend>Valor da doação</legend>
                <div class="grelha-valores">
                <label class="opcao-valor"><input type="radio" class="oculto" name="valor" id="valor-20"><strong>KZ 20,00</strong><small>+20 pontos</small></label>
                <label class="opcao-valor"><input type="radio" class="oculto" name="valor" id="valor-50" checked><strong>KZ 50,00</strong><small>+50 pontos</small></label>
                <label class="opcao-valor"><input type="radio" class="oculto" name="valor" id="valor-100"><strong>KZ 100,00</strong><small>+100 pontos</small></label>
                <label class="opcao-valor"><input type="radio" class="oculto" name="valor" id="valor-200"><strong>KZ 200,00</strong><small>+200 pontos</small></label>
                </div>
                <label class="opcao-valor opcao-outro-valor"><input type="radio" class="oculto" name="valor" id="outro-valor"><strong>Outro valor</strong></label>
                <label class="campo-valor">Valor em Kwanza (mínimo 5)<input id="valor-escolhido" type="number" min="5" step="0.01" placeholder="5.00" required></label>
              </fieldset>
              <div class="nota-linha"><span>Pontos que vai ganhar</span><strong class="para-20"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 20 pontos</strong><strong class="para-50"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 50 pontos</strong><strong class="para-100"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 100 pontos</strong><strong class="para-200"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 200 pontos</strong><strong class="para-outro-valor"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 1 ponto por cada R$ 1</strong></div>
              <a class="botao botao-principal botao-largo continuar" href="#pagamento">Continuar para o pagamento <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg></a>
            </div>

            <div class="passo-corpo passo-2" id="pagamento">
              <fieldset>
                <legend>Método de pagamento</legend>
                <div class="opcoes-pagamento">
                <label class="opcao-pagamento"><input type="radio" name="pagamento" checked><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg></span><strong>paypal</strong></label>
                <label class="opcao-pagamento"><input type="radio" name="pagamento"><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg></span><strong>express</strong></label>
                <label class="opcao-pagamento"><input type="radio" name="pagamento"><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg></span><strong>paypay</strong></label>
                </div>
              </fieldset>
              <div class="nota-linha"><span>Total da doação</span><strong class="para-20">KZ 20,00</strong><strong class="para-50">R$ 50,00</strong><strong class="para-100">R$ 100,00</strong><strong class="para-200">R$ 200,00</strong><strong class="para-outro-valor">O valor que indicou</strong></div>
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
          <a class="botao botao-principal botao-largo" href="dashboard.php">Voltar ao painel</a>
          <a class="botao botao-contorno botao-largo" href="donate-money.php">Fazer outra doação</a>
        </section>
      </form>
    </main>
<?php require __DIR__ . '/../partes/footer.php'; ?>
