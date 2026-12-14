
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../styles/index.css">
    <link rel="stylesheet" href="../styles/dashboard.css">

    <title>Kizola - Painel de Controlo</title>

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
            background: #f8f8f8;
            color: #222;
        }

        .container {
            width: 80%;
            margin: 45px auto;
        }

        /* Cabeçalho */

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header small {
            color: #c90019;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .header h1 {
            font-size: 28px;
            margin: 12px 0 8px;
        }

        .header p {
            color: #888;
            font-size: 14px;
        }

        .level {
            color: #a46b24;
            font-size: 12px;
            font-weight: bold;
        }

        /* Pontuação */

        .points-area {
            display: grid;
            grid-template-columns: 2fr 1.1fr;
            gap: 17px;
            margin-bottom: 33px;
        }

        .points-card {
            background: #e60012;
            color: white;
            padding: 27px 25px;
            border-radius: 13px;
        }

        .points-card p {
            font-size: 13px;
        }

        .points-card h2 {
            font-size: 50px;
            margin: 8px 0;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            margin: 10px 0 20px;
        }

        .progress {
            width: 100%;
            height: 6px;
            background: #f16a74;
            border-radius: 10px;
            margin-bottom: 22px;
        }

        .progress-bar {
            width: 62%;
            height: 6px;
            background: white;
            border-radius: 10px;
        }

        /* Estatísticas */

        .statistics {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e5e5e5;
            border-radius: 12px;
            padding: 14px;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .stat-icon {
            background: #fff0f1;
            color: #d90019;
            width: 37px;
            height: 37px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .stat-card small {
            color: #888;
            font-size: 11px;
        }

        .stat-card h3 {
            font-size: 16px;
            margin-top: 3px;
        }

        /* Ações rápidas */

        .section-title {
            font-size: 20px;
            margin-bottom: 14px;
        }

        .actions {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 35px;
        }

        .action-card {
            background: white;
            border: 1px solid #e5e5e5;
            border-radius: 12px;
            padding: 18px;
            min-height: 180px;
        }

        .action-icon {
            width: 40px;
            height: 40px;
            background: #fff0f1;
            color: #d90019;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 21px;
            margin-bottom: 14px;
        }

        .action-card h3 {
            font-size: 15px;
            margin-bottom: 7px;
        }

        .action-card p {
            color: #888;
            font-size: 12px;
            margin-bottom: 35px;
        }

        .action-card a {
            color: var(--muted);
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }

        .action-card a:hover {
            color: var(--muted);
        }

        /* Doações recentes */

        .recent-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .recent-header a {
            color: var(--muted);
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }

        .recent-card {
            background: white;
            border: 1px solid #e5e5e5;
            border-radius: 12px;
            padding: 20px;
        }

        .donation {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .donation:last-child {
            border-bottom: none;
        }

        .donation p {
            font-size: 13px;
        }

        .donation small {
            color: #888;
        }

        .donation strong {
            color: #c90019;
            font-size: 13px;
        }

        /* Adaptação para dispositivos móveis */

        @media (max-width: 768px) {

            .container {
                width: 92%;
                margin: 25px auto;
            }

            .points-area {
                grid-template-columns: 1fr;
            }

            .actions {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 23px;
            }

            .points-card h2 {
                font-size: 40px;
            }
        }
    </style>

    <link rel="stylesheet" href="../styles/global.css">
</head>

<body>

    <!-- Barra de navegação -->

    <nav>

        <div class="logo">

            <span>
                <strong class="name">Kizola</strong>
                <br>
                <small>DOAR · TRANSFORMAR</small>
            </span>

        </div>

        <div class="button-nav nav-links">

            <a href="../pages/dashboard.php" class="a">
                Painel de controlo
            </a>

            <a href="../pages/doar.php" class="a">
                Doar
            </a>

            <a href="../pages/recompensas.php" class="a">
                Recompensas
            </a>

            <a href="../pages/lideres.php" class="a">
                Quadro de líderes
            </a>

            <a class="link-perfil" href="../pages/perfil.php">G</a>

            <button class="link-logout">↪</button>

        </div>

    </nav>


    <!-- Conteúdo principal -->

    <div class="container">

        <!-- Cabeçalho -->

        <div class="header">

            <div>
                <small>A SUA CONTA KIZOLA</small>

                <h1>Olá, João</h1>

                <p>É um prazer ter-te connosco.</p>
            </div>

            <div class="level">
                Nível Ouro
            </div>

        </div>


        <!-- Pontos e estatísticas -->

        <div class="points-area">

            <div class="points-card">

                <p>Os teus pontos Kizola</p>

                <h2>3,100</h2>

                <div class="progress-info">

                    <span>Progresso para Diamante</span>

                    <span>3,100 / 5,000 pts</span>

                </div>

                <div class="progress">

                    <div class="progress-bar"></div>

                </div>

                <p>Faltam 1,900 pontos para alcançar Diamante</p>

            </div>


            <!-- Estatísticas do utilizador -->

            <div class="statistics">

                <div class="stat-card">

                    <div class="stat-icon">+</div>

                    <div>
                        <small>Total de doações</small>
                        <h3>5</h3>
                    </div>

                </div>


                <div class="stat-card">

                    <div class="stat-icon">↗</div>

                    <div>
                        <small>Pontos conquistados</small>
                        <h3>3,100</h3>
                    </div>

                </div>


                <div class="stat-card">

                    <div class="stat-icon">♜</div>

                    <div>
                        <small>Nível actual</small>
                        <h3>Ouro</h3>
                    </div>

                    <span style="margin-left:auto;">→</span>

                </div>

            </div>

        </div>


        <!-- Ações rápidas -->

        <h2 class="section-title">Ações rápidas</h2>

        <div class="actions">

            <!-- Doar dinheiro -->

            <div class="action-card">

                <div class="action-icon">$</div>

                <h3>Doar dinheiro</h3>

                <p>Faz uma doação financeira e ganha pontos.</p>

                <a href="../pages/doar.php">Doar agora →</a>

            </div>


            <!-- Agendar recolha -->

            <div class="action-card">

                <div class="action-icon">▤</div>

                <h3>Agendar recolha</h3>

                <p>Agenda a recolha de bens materiais.</p>

                <a href="../pages/doar-fisica.php">Agendar →</a>

            </div>


            <!-- Recompensas -->

            <div class="action-card">

                <div class="action-icon">🎁</div>

                <h3>Resgatar recompensas</h3>

                <p>Troca os teus pontos por ofertas dos parceiros.</p>

                <a href="../pages/recompensas.php">Ver recompensas →</a>

            </div>

        </div>


        <!-- Doações recentes -->

        <div class="recent-header">

            <h2 class="section-title">Doações recentes</h2>

            <a href="#">Ver todas →</a>

        </div>


        <!-- Histórico de doações -->

        <div class="recent-card">

            <div class="donation">

                <div>
                    <p>Doação à comunidade</p>
                    <small>05 de Dezembro de 2026</small>
                </div>

                <strong>+500 pts</strong>

            </div>


            <div class="donation">

                <div>
                    <p>Doação de roupas</p>
                    <small>02 de Dezembro de 2026</small>
                </div>

                <strong>+300 pts</strong>

            </div>


            <div class="donation">

                <div>
                    <p>Doação de alimentos</p>
                    <small>28 de Novembro de 2026</small>
                </div>

                <strong>+700 pts</strong>

            </div>

        </div>

    </div>

</body>
</html>
