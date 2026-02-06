<?php
// Buscar turmas
$stmt = $db->query("
    SELECT c.*, u.name as teacher_name 
    FROM classes c 
    LEFT JOIN users u ON c.teacher_id = u.id 
    ORDER BY c.name ASC
");
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Buscar professores para o select
$stmt = $db->query("SELECT id, name FROM users WHERE role = 'professor' OR role = 'admin' ORDER BY name");
$teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content-header">
    <h2 class="content-title">Gerenciar Turmas</h2>
    <button onclick="openModal('modalNovaTurma')" class="btn btn-primary btn-sm">+ Nova Turma</button>
</div>

<!-- Fallback de compatibilidade: elemento esperado por JS antigo -->
<div style="display:none;">
    <input type="number" id="activity_points" value="" />
    <!-- Nota: só existe na aba Turmas para evitar duplicidade de IDs na aba Atividades -->
    <!-- Removível após confirmação de que o front está servindo o JS atualizado -->
    <!-- Mantém a página estável mesmo que um JS antigo tente acessar #activity_points -->
    
</div>

<?php if (empty($classes)): ?>
    <div class="empty-state">
        <p>Nenhuma turma cadastrada ainda.</p>
    </div>
<?php else: ?>
    <?php foreach ($classes as $class): ?>
        <div class="list-item">
            <div class="list-item-info">
                <h3><?php echo htmlspecialchars($class['name']); ?></h3>
                <p>
                    <?php echo htmlspecialchars($class['year']); ?> • 
                    <?php echo $class['points']; ?> pontos • 
                    <?php echo $class['teacher_name'] ? htmlspecialchars($class['teacher_name']) : 'Sem professor'; ?>
                </p>
            </div>
            <div class="list-item-actions">
                <button onclick="editClassSafe(<?php echo $class['id']; ?>)" class="btn btn-warning btn-sm">Editar</button>
                <?php if (isAdmin()): ?>
                <button onclick="deleteClass(<?php echo $class['id']; ?>)" class="btn btn-danger btn-sm">Excluir</button>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

            <!-- Função segura local: evita conflito com versões antigas do script global -->
            <script>
                window.editClassSafe = async function(id) {
                    try {
                        console.debug('[editClassSafe] Buscando turma', id);
                        const response = await fetch(`api/turmas.php?id=${id}`);
                        const data = await response.json();
                        if (data && data.success) {
                            const turma = data.data || {};
                            const byId = (x) => document.getElementById(x);
                            const titleEl = document.querySelector('#modalNovaTurma .modal-title');
                            const btnEl = document.querySelector('#formNovaTurma button[type="submit"]');
                            if (byId('class_id')) byId('class_id').value = turma.id || '';
                            if (byId('class_name')) byId('class_name').value = turma.name || '';
                            if (byId('class_year')) byId('class_year').value = turma.year || '';
                            if (byId('class_teacher')) byId('class_teacher').value = turma.teacher_id || '';
                            if (titleEl) titleEl.textContent = 'Editar Turma';
                            if (btnEl) btnEl.textContent = 'Salvar';
                            openModal('modalNovaTurma');
                        } else {
                            console.warn('[editClassSafe] Falha API:', data);
                            alert('Não foi possível carregar a turma: ' + ((data && data.message) || 'erro desconhecido'));
                            const titleEl = document.querySelector('#modalNovaTurma .modal-title');
                            const btnEl = document.querySelector('#formNovaTurma button[type="submit"]');
                            if (titleEl) titleEl.textContent = 'Editar Turma';
                            if (btnEl) btnEl.textContent = 'Salvar';
                            openModal('modalNovaTurma');
                        }
                    } catch (e) {
                        console.error('[editClassSafe] Erro:', e);
                        alert('Erro ao carregar turma: ' + e.message);
                    }
                }
                // Compat: se algum botão ainda chamar editClass, redireciona para a versão segura
                window.editClass = window.editClassSafe;
            </script>

<!-- Modal Nova Turma -->
<div id="modalNovaTurma" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Nova Turma</h3>
            <button onclick="closeModal('modalNovaTurma')" class="modal-close">&times;</button>
        </div>
        <form id="formNovaTurma" onsubmit="return saveClass(event)">
            <input type="hidden" name="id" id="class_id">
            
            <div class="form-group">
                <label class="form-label">Nome da Turma</label>
                <input type="text" name="name" id="class_name" class="form-input" placeholder="Ex: 6° Ano A" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Ano</label>
                <select name="year" id="class_year" class="form-select" required>
                    <option value="6° Ano">6° Ano</option>
                    <option value="7° Ano">7° Ano</option>
                    <option value="8° Ano">8° Ano</option>
                    <option value="9° Ano">9° Ano</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Professor Responsável</label>
                <select name="teacher_id" id="class_teacher" class="form-select">
                    <option value="">Selecione um professor</option>
                    <?php foreach ($teachers as $teacher): ?>
                        <option value="<?php echo $teacher['id']; ?>"><?php echo htmlspecialchars($teacher['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Criar</button>
        </form>
    </div>
</div>

