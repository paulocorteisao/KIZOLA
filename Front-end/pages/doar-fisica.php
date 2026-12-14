
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kizola - Agendar Recolha</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Inter", system-ui, sans-serif;
        }
        a{
            text-decoration: none;
            color: var(--muted);
        }

        body {
            background-color: #f8f8f8;
            color: #222;
        }

        /* Área principal */

        .container {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 55px 15px;
        }

        /* Botão voltar */

        .voltar {
            width: 720px;
            margin-bottom: 20px;
        }

        .voltar a {
            color: var(--muted);
            text-decoration: none;
            font-size: 14px;
        }

        .voltar a:hover {
            color: var(--muted);
        }

        /* Cartão principal */

        .card {
            width: 720px;
            background-color: white;
            border: 1px solid #e5e5e5;
            border-radius: 12px;
        }

        /* Cabeçalho do cartão */

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 22px;
            border-bottom: 1px solid #e5e5e5;
        }

        .icon {
            width: 40px;
            height: 40px;
            background-color: #fff0f1;
            color: #cc0010;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 20px;
        }

        .card-header h2 {
            font-size: 17px;
            margin-bottom: 5px;
        }

        .card-header p {
            color: #888;
            font-size: 12px;
        }

        /* Formulário */

        .formulario {
            padding: 22px;
        }

        .campos {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }

        .campo {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .campo label {
            font-size: 12px;
            font-weight: bold;
        }

        .campo input,
        .campo select {
            width: 100%;
            height: 44px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 0 12px;
            font-size: 13px;
            background-color: white;
        }

        /* Opções de doação */

        .pergunta {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .opcoes {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 18px;
        }

        .opcao {
            height: 68px;
            border: 1px solid #ddd;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 25px;
            cursor: pointer;
        }

        .opcao:hover {
            border-color: #cc0010;
        }

        .opcao.selecionada {
            border: 1px solid #cc0010;
            background-color: #fffafa;
        }

        .opcao input {
            width: 25px;
            height: 25px;
            accent-color: #cc0010;
            cursor: pointer;
        }

        .opcao span {
            font-size: 13px;
            font-weight: bold;
            width: 120px;
        }

        .opcao-icon {
            color: #cc0010;
            font-size: 17px;
        }

        /* Informações adicionais */

        .informacao {
            background-color: #f8f8f8;
            border-radius: 9px;
            padding: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            gap: 10px;
        }

        .informacao small {
            color: #888;
            font-size: 11px;
        }

        .informacao strong {
            font-size: 12px;
            text-align: right;
        }

        /* Botão confirmar */

        .confirmar {
            width: 100%;
            height: 43px;
            background-color: #e60012;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 3px;
        }

        .confirmar:hover {
            background-color: #bd0010;
        }

        /* Responsividade */

        @media (max-width: 768px) {

            .voltar,
            .card {
                width: 100%;
            }

            .container {
                padding: 30px 15px;
            }

            .campos {
                grid-template-columns: 1fr;
            }

            .opcao {
                padding: 12px;
            }

            .opcao span {
                width: 110px;
                font-size: 11px;
            }

            .informacao {
                flex-direction: column;
                align-items: flex-start;
            }

            .informacao strong {
                text-align: left;
            }

        }

    </style>

    <link rel="stylesheet" href="../styles/global.css">
</head>

<body>

    <div class="container">

        <!-- Botão voltar -->

        <div class="voltar">
            <a href="../pages/dashboard.php">← Voltar</a>
        </div>


        <!-- Cartão principal -->

        <div class="card">

            <!-- Cabeçalho -->

            <div class="card-header">

                <div class="icon">▤</div>

                <div>
                    <h2>Escolha uma data e um local.</h2>

                    <p>
                        Seleccione quando e como fazer a sua doação.
                    </p>
                </div>

            </div>


            <!-- Formulário -->

            <div class="formulario">

                <form action="../pages/coleta.php" method="POST">

                    <!-- Data e horário -->

                    <div class="campos">

                        <div class="campo">

                            <label>Data da doação</label>

                            <input type="date" name="data">

                        </div>


                        <div class="campo">

                            <label>Horário preferencial</label>

                            <select name="horario">

                                <option value="08:00">08:00</option>

                                <option value="09:00">09:00</option>

                                <option value="10:00" selected>10:00</option>

                                <option value="11:00">11:00</option>

                                <option value="12:00">12:00</option>

                                <option value="14:00">14:00</option>

                                <option value="15:00">15:00</option>

                                <option value="16:00">16:00</option>

                            </select>

                        </div>

                    </div>


                    <!-- Tipo de doação -->

                    <p class="pergunta">
                        Como gostaria de fazer a sua doação?
                    </p>


                    <div class="opcoes">

                        <!-- Ponto de recolha -->

                        <label class="opcao selecionada">

                            <input
                                type="radio"
                                name="tipo_doacao"
                                value="ponto_recolha"
                                checked
                            >

                            <div class="opcao-icon">⌖</div>

                            <span>
                                Deixe num ponto de recolha.
                            </span>

                        </label>


                        <!-- Recolha ao domicílio -->

                        <label class="opcao">

                            <input
                                type="radio"
                                name="tipo_doacao"
                                value="domicilio"
                            >

                            <div class="opcao-icon">⌂</div>

                            <span>
                                Recolha ao domicílio.
                            </span>

                        </label>

                    </div>


                    <!-- Informações adicionais -->

                    <div class="informacao">

                        <small>Ponto de recolha</small>

                        <strong>
                            Escolha um estabelecimento parceiro da Kizola ao chegar.
                        </strong>

                    </div>


                    <div class="informacao">

                        <small>Outros pontos disponíveis</small>

                        <strong>
                            + 150 pontos
                        </strong>

                    </div>


                    <!-- Confirmar -->

                    <button type="submit" class="confirmar">
                       Confirmar agendamento
                    </button>

                </form>

            </div>

        </div>

    </div>

</body>
</html>
