<?php require_once 'conexao.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Arquivos - Fala UESPI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- MENU LATERAL FIXO -->
<nav class="sidebar" aria-label="Menu Principal">
    <div class="logo-area">
       <img src="img/uespi.png"
         alt="Logo UESPI"
         class="logo-uespi">

    <div class="logo-texto">
        <h2>Fala UESPI</h2>
        <small>Ouvidoria Geral</small>
    </div>
    </div>

    <ul class="nav-links">
        <li><a href="index.php">Inicio</a></li>
        <li><a href="manifestacao.php">Nova Manifestação</a></li>
        <li><a href="index.php#acompanhar">Acompanhar_Protocolo</a></li>
        <li><a href="transparencia.php">Transparência</a></li>
        <li><a href="arquivos.php" class="active">Arquivos</a></li>
        <li><a href="index.php#faq">FAQ</a></li>
        <li><a href="https://wa.me/5586994844627" target="_blank">WhatsApp</a></li>
        <li><a href="chat.php">Chat</a></li>
            <li class="login-item">
       <a href="login.php" class="login-admin"> Login Admin </a> </li> </ul> </nav>

 <!-- Barra Superior de Acessibilidade -->
    <div class="accessibility-bar">
    <button class="access-btn" onclick="window.pureVolume ? null : document.querySelector('[vw-access-button]').click();">
        Acessível em Libras
    </button>

    <button class="access-btn" id="toggle-contrast">
        Alto Contraste
    </button>

    <button class="access-btn" id="toggle-dark">
        Modo Escuro
    </button>

    <!-- Botões de Zoom da Fonte -->
    <button class="access-btn" id="font-increase" title="Aumentar Fonte">
        🔍+
    </button>

    <button class="access-btn" id="font-decrease" title="Diminuir Fonte">
        🔍-
    </button>
    
</div>



<main class="main-content">
<div class="container">

    <div class="banner">
        <h1>Arquivos Institucionais</h1>
        <p>Consulte leis, decretos, resoluções e relatórios relacionados à Ouvidoria Universitária.</p>
    </div>

    <!-- LEIS -->
    <div class="section">
        <h2>📚 Leis</h2>

        <div class="cards-grid">

            <div class="card-transp">
                <h3>Lei de Acesso à Informação</h3>
                <p>Lei nº 12.527/2011.</p>

                <a href="arquivos/lei_acesso_informacao.pdf"
                   target="_blank"
                   class="btn-primary">
                    Visualizar
                </a>
            </div>

            <div class="card-transp">
                <h3>Lei Geral de Proteção de Dados</h3>
                <p>Lei nº 13.709/2018.</p>

                <a href="arquivos/lgpd.pdf"
                   target="_blank"
                   class="btn-primary">
                    Visualizar
                </a>
            </div>

        </div>
    </div>

    <!-- DECRETOS -->
    <div class="section">
        <h2>📜 Decretos</h2>

        <div class="cards-grid">

            <div class="card-transp">
                <h3>Decreto de Transparência</h3>
                <p>Normas aplicáveis à administração pública.</p>

                <a href="arquivos/decreto_transparencia.pdf"
                   target="_blank"
                   class="btn-primary">
                    Visualizar
                </a>
            </div>

        </div>
    </div>

    <!-- RESOLUÇÕES -->
    <div class="section">
        <h2>🏛️ Resoluções</h2>

        <div class="cards-grid">

            <div class="card-transp">
                <h3>Resolução da Ouvidoria</h3>
                <p>Normas de funcionamento da Ouvidoria.</p>

                <a href="arquivos/resolucao_ouvidoria.pdf"
                   target="_blank"
                   class="btn-primary">
                    Visualizar
                </a>
            </div>

        </div>
    </div>

    <!-- RELATÓRIOS -->
    <div class="section">
        <h2>📊 Relatórios</h2>

        <div class="cards-grid">

            <div class="card-transp">
                <h3>Relatório Anual 2025</h3>
                <p>Atendimentos realizados pela Ouvidoria.</p>

                <a href="arquivos/relatorio_2025.pdf"
                   target="_blank"
                   class="btn-primary">
                    Baixar
                </a>
            </div>

            <div class="card-transp">
                <h3>Relatório Semestral 2026</h3>
                <p>Indicadores e estatísticas.</p>

                <a href="arquivos/relatorio_2026.pdf"
                   target="_blank"
                   class="btn-primary">
                    Baixar
                </a>
            </div>

           
</div>



        </div>
    </div>

</div>
</main>

<script src="script.js"></script>

</body>
</html>