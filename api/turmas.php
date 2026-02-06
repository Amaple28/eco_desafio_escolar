<?php
require_once '../config.php';
requireLogin();

header('Content-Type: application/json');

$db = getDB();

// GET - Buscar turma específica
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $stmt = $db->prepare("SELECT * FROM classes WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $class = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($class) {
        echo json_encode(['success' => true, 'data' => $class]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Turma não encontrada']);
    }
    exit;
}

// POST - Criar ou atualizar turma
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) && !empty($_POST['id']) ? $_POST['id'] : null;
    $name = trim($_POST['name']);
    $year = $_POST['year'];
    $teacher_id = !empty($_POST['teacher_id']) ? $_POST['teacher_id'] : null;
    
    if (empty($name) || empty($year)) {
        echo json_encode(['success' => false, 'message' => 'Nome e ano são obrigatórios']);
        exit;
    }
    
    try {
        if ($id) {
            // Atualizar
            $stmt = $db->prepare("UPDATE classes SET name = ?, year = ?, teacher_id = ? WHERE id = ?");
            $stmt->execute([$name, $year, $teacher_id, $id]);
            echo json_encode(['success' => true, 'message' => 'Turma atualizada com sucesso!']);
        } else {
            // Criar
            $stmt = $db->prepare("INSERT INTO classes (name, year, teacher_id) VALUES (?, ?, ?)");
            $stmt->execute([$name, $year, $teacher_id]);
            echo json_encode(['success' => true, 'message' => 'Turma criada com sucesso!']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro ao salvar turma: ' . $e->getMessage()]);
    }
    exit;
}

// DELETE - Excluir turma
if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($_GET['id'])) {
    requireAdmin();
    
    try {
        $stmt = $db->prepare("DELETE FROM classes WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        echo json_encode(['success' => true, 'message' => 'Turma excluída com sucesso!']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro ao excluir turma: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Método não permitido']);
?>

