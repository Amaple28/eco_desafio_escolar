<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoDesafio Escolar - Acesso Negado</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/x-icon" href="assets/images/logo_icone.svg">
</head>
<body class="bg-mint">
    <div class="container-sm">
        <div class="logo-container">
            <div class="logo">
                <img src="assets/images/logo_tp.png" alt="EcoDesafio Escolar Logo" class="logo-image">
            </div>
        </div>

        <div class="card auth-card text-center">
            <h2 class="title" style="font-size: 1.75rem; color: var(--color-primary); margin-bottom: 1rem;">Acesso Negado</h2>
            <p class="subtitle" style="margin-bottom: 2rem;">Você não tem permissão para acessar esta área.</p>
            <p style="color: var(--color-gray-600); margin-bottom: 2rem;">Entre em contato com o administrador para obter acesso.</p>
            
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <a href="index.php" class="btn btn-primary">Ir para o Ranking</a>
                <a href="logout.php" class="btn btn-secondary">Sair</a>
            </div>
        </div>
    </div>
    <?php include 'sections/footer.php'; ?>
</body>
</html>

