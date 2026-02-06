<?php
// Buscar atividades
$stmt = $db->query("SELECT * FROM activities ORDER BY name ASC");
$activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content-header">
    <h2 class="content-title">Gerenciar Atividades</h2>
    <button onclick="openModal('modalNovaAtividade')" class="btn btn-primary btn-sm">+ Nova Atividade</button>
</div>

<?php if (empty($activities)): ?>
    <div class="empty-state">
        <p>Nenhuma atividade cadastrada ainda.</p>
    </div>
<?php else: ?>
    <?php foreach ($activities as $activity): ?>
        <div class="list-item">
            <div class="list-item-info">
                <h3><?php echo htmlspecialchars($activity['name']); ?></h3>
                <p>
                    <?php echo htmlspecialchars($activity['description']); ?><br>
                    <strong><?php echo $activity['points']; ?> pontos</strong>
                </p>
            </div>
            <div class="list-item-actions">
                <button onclick="editActivity(<?php echo $activity['id']; ?>)" class="btn btn-warning btn-sm">Editar</button>
                <?php if (isAdmin()): ?>
                <button onclick="deleteActivity(<?php echo $activity['id']; ?>)" class="btn btn-danger btn-sm">Excluir</button>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Modal Nova Atividade -->
<div id="modalNovaAtividade" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Nova Atividade</h3>
            <button onclick="closeModal('modalNovaAtividade')" class="modal-close">&times;</button>
        </div>
        <form id="formNovaAtividade" onsubmit="return saveActivity(event)">
            <input type="hidden" name="id" id="activity_id">
            
            <div class="form-group">
                <label class="form-label">Nome da Atividade</label>
                <input type="text" name="name" id="activity_name" class="form-input" placeholder="Ex: Coleta Seletiva" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Descrição</label>
                <textarea name="description" id="activity_description" class="form-textarea" placeholder="Descreva a atividade..."></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">Pontuação</label>
                <input type="number" name="points" id="activity_points" class="form-input" placeholder="Ex: 50" required min="1">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Criar</button>
        </form>
    </div>
</div>

<!-- Expõe no front se usuário é admin para o JS controlar edição de pontos -->
<script>
  window.IS_ADMIN = <?php echo isAdmin() ? 'true' : 'false'; ?>;
</script>

