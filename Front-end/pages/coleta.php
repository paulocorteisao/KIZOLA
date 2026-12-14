<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Coleta agendada</title>
  <style>
     a{
            text-decoration: none;
            color: var(--muted);
        }
    body {
      margin: 0;
      padding: 80px 20px;
      background-color: #f8f8f8;
      font-family: "Inter", system-ui, sans-serif;
    }

    .cartao {
      max-width: 360px;
      margin: 0 auto;
      background-color: white;
      border: 1px solid #e5e5e5;
      border-radius: 20px;
      padding: 34px;
      text-align: center;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    }

    .icone {
      width: 68px;
      height: 68px;
      margin: 0 auto 20px;
      background-color: #dcfce7;
      color: #15803d;
      border-radius: 50%;
      font-size: 34px;
      line-height: 68px;
    }

    h1 {
      margin: 0 0 10px;
      font-size: 26px;
      color: #1a1a1a;
    }

    .texto {
      margin: 0 0 24px;
      font-size: 14px;
      color: #666;
      line-height: 1.6;
    }

    .info {
      background-color: #f4f4f4;
      border-radius: 10px;
      padding: 14px 12px;
      margin-bottom: 14px;
      text-align: left;
    }

    .info strong {
      display: block;
      font-size: 13px;
      margin-bottom: 8px;
      color: #1a1a1a;
    }

    .info span {
      font-size: 13px;
      color: #666;
    }

    .pontos {
      background-color: #fde8e8;
      border-radius: 10px;
      padding: 16px;
      margin-bottom: 18px;
    }

    .pontos .pequeno {
      font-size: 12px;
      color: #666;
      margin: 0;
    }

    .pontos .grande {
      font-size: 22px;
      font-weight: bold;
      color: #e30613;
      margin: 8px 0;
    }

    .botao {
      display: block;
      box-sizing: border-box;
      width: 100%;
      padding: 13px;
      margin-bottom: 10px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: bold;
      cursor: pointer;
    }

    .vermelho {
      background-color: #e30613;
      color: white;
      border: none;
    }

    .branco {
      background-color: white;
      color: #333;
      border: 1px solid #ccc;
    }
    a.vermelho { color: white; }
    a.branco { color: #333; }
  </style>
    <link rel="stylesheet" href="../styles/global.css">
</head>
<body>

  <div class="cartao">
    <div class="icone">✓</div>

    <h1>Coleta agendada!</h1>
    <p class="texto">
      Por favor, entregue sua doação em um de nossos pontos de coleta no horário agendado.
    </p>

    <div class="info">
      <strong>Outros itens</strong>
      <span>9 de dezembro de 2026 às 10:00</span>
    </div>

    <div class="pontos">
      <p class="pequeno">Pontos a serem ganhos</p>
      <p class="grande">✦ 150 pontos</p>
      <p class="pequeno">Os pontos são atribuídos após a confirmação.</p>
    </div>

    <a class="botao vermelho" href="../pages/dashboard.php">Voltar ao painel</a>
  <a class="botao branco" href="../pages/doar-fisica.php">Agendar outra doação</a>
  </div>

</body>
</html>