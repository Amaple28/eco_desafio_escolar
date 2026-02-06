<?php
// Buscar registros
$stmt = $db->query("
    SELECT r.*, 
           c.name as class_name, 
           c.year as class_year,
           a.name as activity_name, 
           a.points as activity_points,
           u.name as user_name
    FROM records r
    JOIN classes c ON r.class_id = c.id
    JOIN activities a ON r.activity_id = a.id
    JOIN users u ON r.user_id = u.id
    ORDER BY r.completed_at DESC
");
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Buscar turmas e atividades para o formulário
$stmt = $db->query("SELECT id, name, year FROM classes ORDER BY name");
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $db->query("SELECT id, name, points FROM activities ORDER BY name");
$activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content-header">
    <h2 class="content-title">Registros de Atividades</h2>
    <button onclick="openModal('modalNovoRegistro')" class="btn btn-primary btn-sm">+ Novo Registro</button>
</div>

<?php if (empty($records)): ?>
    <div class="empty-state">
        <p>Nenhum registro cadastrado ainda.</p>
    </div>
<?php else: ?>
    <?php foreach ($records as $record): ?>
        <div class="list-item">
            <div class="list-item-info">
                <h3><?php echo htmlspecialchars($record['activity_name']); ?></h3>
                <p>
                    <?php echo htmlspecialchars($record['class_name']); ?> (<?php echo htmlspecialchars($record['class_year']); ?>)<br>
                    <strong><?php echo $record['activity_points']; ?> pontos</strong> • 
                    <?php echo date('d/m/Y', strtotime($record['completed_at'])); ?><br>
                    Registrado por: <?php echo htmlspecialchars($record['user_name']); ?>
                </p>
            </div>
            <div class="list-item-actions">
                <button onclick="viewRecord(<?php echo $record['id']; ?>)" class="btn btn-info btn-sm">Ver detalhes</button>
                <?php if (isAdmin()): ?>
                <button onclick="deleteRecord(<?php echo $record['id']; ?>)" class="btn btn-danger btn-sm">Excluir</button>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Modal Novo Registro -->
<div id="modalNovoRegistro" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Novo Registro</h3>
            <button onclick="closeModal('modalNovoRegistro')" class="modal-close">&times;</button>
        </div>
        <form id="formNovoRegistro" onsubmit="return saveRecord(event)" enctype="multipart/form-data">
            <div class="form-group">
                <label class="form-label">Turma</label>
                <select name="class_id" id="record_class" class="form-select" required>
                    <option value="">Selecione uma turma</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?php echo $class['id']; ?>"><?php echo htmlspecialchars($class['name']); ?> (<?php echo htmlspecialchars($class['year']); ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Atividade</label>
                <select name="activity_id" id="record_activity" class="form-select" required>
                    <option value="">Selecione uma atividade</option>
                    <?php foreach ($activities as $activity): ?>
                        <option value="<?php echo $activity['id']; ?>"><?php echo htmlspecialchars($activity['name']); ?> (<?php echo $activity['points']; ?> pontos)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Imagem da Atividade (opcional)</label>
                <input type="file" name="image" id="record_image" class="form-input" accept="image/*">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Registrar</button>
        </form>
    </div>
</div>

<!-- Modal Ver Registro -->
<div id="modalVerRegistro" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Detalhes do Registro</h3>
            <button onclick="closeModal('modalVerRegistro')" class="modal-close">&times;</button>
        </div>
        <div id="recordDetails"></div>
    </div>
</div>

