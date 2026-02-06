<?php
require_once 'config.php';

$error = '';
$success = '';
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = getDB();
    
    if (isset($_POST['register'])) {
        // Cadastro
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        
        if (empty($name) || empty($email) || empty($password)) {
            $error = 'Todos os campos são obrigatórios.';
        } else {
            // Verificar se email já existe
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $error = 'Este email já está cadastrado.';
            } else {
                // Criar usuário
                $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'professor']);
                
                $success = 'Cadastro realizado com sucesso! Aguarde a aprovação do administrador.';
                $mode = 'login';
            }
        }
    } elseif (isset($_POST['login'])) {
        // Login
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        
        if (empty($email) || empty($password)) {
            $error = 'Email e senha são obrigatórios.';
        } else {
            $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Email ou senha incorretos.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoDesafio Escolar - <?php echo $mode === 'login' ? 'Entrar' : 'Cadastrar'; ?></title>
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

        <div class="card auth-card">
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <?php if ($mode === 'login'): ?>
                <!-- Login Form -->
                <h2 class="title text-center" style="font-size: 1.75rem; margin-bottom: 0.5rem;">Entrar</h2>
                <p class="subtitle text-center" style="margin-bottom: 2rem;">Entre com suas credenciais para acessar o sistema</p>
                
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-input" placeholder="seu@email.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Senha</label>
                        <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                    </div>
                    
                    <button type="submit" name="login" class="btn btn-primary" style="width: 100%; margin-bottom: 1rem;">Entrar</button>
                    
                    <a href="auth.php?mode=register" class="btn btn-outline" style="width: 100%; display: block; text-align: center;">Não tem conta? Cadastre-se</a>
                </form>
            <?php else: ?>
                <!-- Register Form -->
                <h2 class="title text-center" style="font-size: 1.75rem; margin-bottom: 0.5rem; color: var(--color-primary);">Cadastrar</h2>
                <p class="subtitle text-center" style="margin-bottom: 2rem;">Crie sua conta para participar do EcoDesafio</p>
                
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Nome Completo</label>
                        <input type="text" name="name" class="form-input" placeholder="Seu nome" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-input" placeholder="seu@email.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Senha</label>
                        <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                    </div>
                    
                    <button type="submit" name="register" class="btn btn-primary" style="width: 100%; margin-bottom: 1rem;">Cadastrar</button>
                    
                    <a href="auth.php?mode=login" class="btn btn-outline" style="width: 100%; display: block; text-align: center;">Já tem conta? Faça login</a>
                </form>
            <?php endif; ?>
        </div>

        <div class="text-center mt-3">
            <a href="index.php" class="btn btn-secondary">← Voltar ao Ranking</a>
        </div>
    </div>
    <?php include 'sections/footer.php'; ?>
</body>
</html>

