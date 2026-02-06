<?php
// Buscar usuários
$stmt = $db->query("SELECT * FROM users ORDER BY name ASC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content-header">
    <h2 class="content-title">Gerenciar Usuários e Permissões</h2>
</div>

<?php if (empty($users)): ?>
    <div class="empty-state">
        <p>Nenhum usuário cadastrado ainda.</p>
    </div>
<?php else: ?>
    <?php foreach ($users as $user): ?>
        <div class="list-item">
            <div class="list-item-info">
                <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                <p>
                    <?php echo htmlspecialchars($user['email']); ?><br>
                    <strong><?php echo $user['role'] === 'admin' ? 'Administrador' : 'Professor'; ?></strong>
                </p>
            </div>
            <div class="list-item-actions">
                <button 
                    onclick="toggleRole(<?php echo $user['id']; ?>, 'professor')" 
                    class="btn btn-sm <?php echo $user['role'] === 'professor' ? 'btn-primary' : 'btn-outline'; ?>">
                    👨‍🏫 Professor
                </button>
                <button 
                    onclick="toggleRole(<?php echo $user['id']; ?>, 'admin')" 
                    class="btn btn-sm <?php echo $user['role'] === 'admin' ? 'btn-primary' : 'btn-outline'; ?>">
                    🔑 Admin
                </button>

                <?php if (isAdmin()): ?>
                <button onclick="deleteUser(<?php echo $user['id']; ?>)" class="btn btn-danger btn-sm">🗑️ Excluir</button>
                <?php endif; ?>

            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

