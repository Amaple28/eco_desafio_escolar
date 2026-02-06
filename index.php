<?php
require_once 'config.php';

// Buscar turmas ordenadas por pontos
$db = getDB();
$stmt = $db->query("
    SELECT c.*, u.name as teacher_name 
    FROM classes c 
    LEFT JOIN users u ON c.teacher_id = u.id 
    ORDER BY c.points DESC, c.name ASC
");
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoDesafio Escolar - Ranking</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/x-icon" href="assets/images/logo_icone.svg">
</head>
<body class="bg-mint">
    <div class="container">
        <!-- Logo -->
        <div class="logo-container">
            <div class="logo">
                <img src="assets/images/logo_tp.png" alt="EcoDesafio Escolar Logo" class="logo-image">
            </div>
        </div>

        <!-- Header -->
        <header class="header">
            <h1 class="title">Ranking das Turmas</h1>
            <p class="subtitle">Acompanhe o desempenho das turmas no EcoDesafio Escolar</p>
            <a href="auth.php" class="btn btn-primary">Área do Professor/Admin</a>
        </header>

        <!-- Ranking -->
        <div class="ranking-container">
            <?php if (empty($classes)): ?>
                <div class="empty-state">
                    <p>Nenhuma turma cadastrada ainda.</p>
                </div>
            <?php else: ?>
                <?php foreach ($classes as $index => $class): ?>
                    <div class="ranking-card">
                        <div class="ranking-position">
                            <?php if ($index === 0): ?>
                                <span class="medal gold">🏆</span>
                            <?php elseif ($index === 1): ?>
                                <span class="medal silver">🥈</span>
                            <?php elseif ($index === 2): ?>
                                <span class="medal bronze">🥉</span>
                            <?php else: ?>
                                <span class="medal">🏅</span>
                            <?php endif; ?>
                        </div>
                        <div class="ranking-info">
                            <h3 class="ranking-name"><?php echo htmlspecialchars($class['name']); ?></h3>
                            <p class="ranking-details">
                                <?php echo htmlspecialchars($class['year']); ?> • 
                                Prof. <?php echo $class['teacher_name'] ? htmlspecialchars($class['teacher_name']) : 'Sem professor'; ?>
                            </p>
                        </div>
                        <div class="ranking-points">
                            <span class="badge badge-success"><?php echo $class['points']; ?> pontos</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <?php include 'sections/footer.php'; ?>
</body>
</html>

