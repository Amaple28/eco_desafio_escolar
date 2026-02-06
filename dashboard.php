<?php
require_once 'config.php';
requireLogin();

$db = getDB();
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'turmas';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoDesafio Escolar - Painel Administrativo</title>
    <link rel="stylesheet" href="assets/css/style.css"> 
    <link rel="icon" type="image/x-icon" href="assets/images/logo_icone.svg">
</head>
<body class="bg-mint">
    <div class="container">
        <!-- Logo -->
        <div class="logo-container">
            <div class="logo">
                <!--<span class="logo-icon">🌱</span>
                <span class="logo-text">EcoDesafio</span>-->
                <img src="assets/images/logo_tp.png" alt="EcoDesafio Escolar Logo" class="logo-image">
            </div>
        </div>

        <!-- Header -->
        <div class="dashboard-header">
            <div class="dashboard-title">
                <div>
                    <h1>Painel Administrativo</h1>
                    <p>Gerencie todo o sistema</p>
                </div>
            </div>
            <div class="dashboard-actions">
                <a href="index.php" class="btn btn-primary btn-sm">Ver Ranking</a>
                <a href="logout.php" class="btn btn-secondary btn-sm">Sair</a>
            </div>
        </div>

        <!-- Tabs -->
        <div class="tabs">
            <a href="dashboard.php?tab=turmas" class="tab tab-turmas <?php echo $tab === 'turmas' ? 'active' : ''; ?>">
                📚 Turmas
            </a>
            <a href="dashboard.php?tab=atividades" class="tab tab-atividades <?php echo $tab === 'atividades' ? 'active' : ''; ?>">
                ✅ Atividades
            </a>
            <a href="dashboard.php?tab=registros" class="tab tab-registros <?php echo $tab === 'registros' ? 'active' : ''; ?>">
                📋 Registros
            </a>
            <?php if (isAdmin()): ?>
            <a href="dashboard.php?tab=usuarios" class="tab tab-usuarios <?php echo $tab === 'usuarios' ? 'active' : ''; ?>">
                👥 Usuários
            </a>
            <?php endif; ?>
        </div>

        <!-- Content -->
        <div class="content">
            <?php
            switch ($tab) {
                case 'turmas':
                    include 'sections/turmas.php';
                    break;
                case 'atividades':
                    include 'sections/atividades.php';
                    break;
                case 'registros':
                    include 'sections/registros.php';
                    break;
                case 'usuarios':
                    if (isAdmin()) {
                        include 'sections/usuarios.php';
                    }
                    break;
                default:
                    include 'sections/turmas.php';
            }
            ?>
        </div>
    </div>

    <?php include 'sections/footer.php'; ?>

    <script src="assets/js/script.v2.js?v=<?php echo filemtime('assets/js/script.v2.js'); ?>"></script>
</body>
</html>

