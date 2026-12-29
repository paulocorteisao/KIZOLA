<?php
$titulo = 'Agendar recolha — Kizola';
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
    'paginas/doar-bens',
];

require __DIR__ . '/../partes/header.php';
?>
    <main class="pagina">
      <form class="fluxo bens">
        <div class="contentor-estreito fluxo-passos">
          <a class="voltar voltar-inicial" href="dashboard.php"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12H4M10 6l-6 6 6 6"/></svg> Voltar</a>
          <a class="voltar voltar-passo" href="#detalhes"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12H4M10 6l-6 6 6 6"/></svg> Voltar</a>
          <section class="painel painel-doacao">
            <div class="painel-titulo passo-1"><span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 8l-9-5-9 5v8l9 5 9-5zM3 8l9 5 9-5M12 13v8"/></svg></span><div><h1>Agendar doação de bens</h1><p>Escolha o que quer doar e descreva os artigos.</p></div></div>
            <div class="painel-titulo passo-2"><span class="icone-accao"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 8l-9-5-9 5v8l9 5 9-5zM3 8l9 5 9-5M12 13v8"/></svg></span><div><h1>Escolha a data e o local</h1><p>Escolha quando e como fazer a doação.</p></div></div>

            <div class="passo-corpo passo-1" id="detalhes">
              <fieldset>
                <legend>Tipo de doação</legend>
                <div class="grelha-tipos">
                  <label class="opcao-tipo"><input type="radio" name="tipo" id="tipo-roupa" checked><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 3L2 7l3 5 2-1v10h10V11l2 1 3-5-6-4a4 4 0 0 1-8 0z"/></svg></span><strong>Roupa e calçado</strong><small>+150 pontos</small></label>
                  <label class="opcao-tipo"><input type="radio" name="tipo" id="tipo-alimentos"><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3v6a3 3 0 0 0 6 0V3M8 3v18M19 21V3c-3 1-4 5-4 10h4"/></svg></span><strong>Alimentos</strong><small>+200 pontos</small></label>
                  <label class="opcao-tipo"><input type="radio" name="tipo" id="tipo-outros"><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21C5 16 3 12.500 3 9a4.500 4.500 0 0 1 9-1.500A4.500 4.500 0 0 1 21 9c0 3.500-2 7-9 12z"/></svg></span><strong>Outros artigos</strong><small>+150 pontos</small></label>
                </div>
              </fieldset>
              <label class="campo">Descreva os artigos<textarea id="descricao" rows="4" placeholder="Por exemplo: 5 camisas, 2 pares de sapatos..." required></textarea></label>
              <a class="botao botao-principal botao-largo continuar" href="#agendamento">Continuar para o agendamento <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg></a>
            </div>

            <div class="passo-corpo passo-2" id="agendamento">
              <div class="duas-colunas">
                <label>Data da doação<input type="date" id="data" min="2026-12-27" required></label>
                <label>Hora preferida<select id="hora" required><option value="">Escolha uma hora</option><option>09:00</option><option>10:00</option><option>11:00</option><option>13:00</option><option>14:00</option><option>15:00</option><option>16:00</option></select></label>
              </div>
              <fieldset>
                <legend>Como prefere doar?</legend>
                <div class="opcoes-entrega">
                  <label class="opcao-pagamento"><input type="radio" name="entrega" id="entrega" checked><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s7-6.200 7-12a7 7 0 0 0-14 0c0 5.800 7 12 7 12z"/><circle cx="12" cy="10" r="2.500"/></svg></span><strong>Entregar num ponto de recolha</strong></label>
                  <label class="opcao-pagamento"><input type="radio" name="entrega" id="domicilio"><span><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11l9-8 9 8M5 10v11h14V10M10 21v-6h4v6"/></svg></span><strong>Recolha ao domicílio</strong></label>
                </div>
              </fieldset>
              <label class="campo para-domicilio">Morada de recolha<input id="morada" placeholder="Rua, número, cidade" required></label>
              <div class="nota-linha para-entrega"><span>Ponto de recolha</span><strong>Escolha um ponto parceiro da Kizola ao chegar.</strong></div>
              <div class="nota-linha para-roupa"><span>Pontos por roupa e calçado</span><strong><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 150 pontos</strong></div><div class="nota-linha para-alimentos"><span>Pontos por alimentos</span><strong><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 200 pontos</strong></div><div class="nota-linha para-outros"><span>Pontos por outros artigos</span><strong><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 150 pontos</strong></div>
              <a class="botao botao-principal botao-largo confirmar" href="#sucesso">Confirmar agendamento</a>
            </div>
          </section>
        </div>

        <section class="cartao-sucesso" id="sucesso">
          <span class="icone-sucesso"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12.500l5 5L20 6.500"/></svg></span>
          <h1>Doação agendada!</h1>
          <p class="para-entrega">Leve a sua doação a um dos nossos pontos de recolha na hora marcada.</p>
          <p class="para-domicilio">A nossa equipa irá recolher a doação na morada indicada.</p>
          <div class="resumo-agendamento"><strong class="para-roupa">Roupa e calçado</strong><strong class="para-alimentos">Alimentos</strong><strong class="para-outros">Outros artigos</strong><span>Na data e hora que escolheu</span></div>
          <div class="pontos-recebidos"><small>Pontos a ganhar</small><strong class="para-roupa"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 150 pontos</strong><strong class="para-alimentos"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 200 pontos</strong><strong class="para-outros"><svg class="icone icone-estrela" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.300 1.1 6.100L12 16.900l-5.400 2.900 1.1-6.100-4.500-4.300 6.100-.8z"/></svg> 150 pontos</strong><small>Os pontos são atribuídos após confirmação.</small></div>
          <a class="botao botao-principal botao-largo" href="dashboard.php">Voltar ao painel</a>
          <a class="botao botao-contorno botao-largo" href="donate-physical.php">Agendar outra doação</a>
        </section>
      </form>
    </main>
<?php require __DIR__ . '/../partes/footer.php'; ?>
