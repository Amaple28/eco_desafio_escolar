<?php
require_once '../config.php';
requireLogin();

header('Content-Type: application/json');

$db = getDB();

// GET - Buscar registro específico
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $stmt = $db->prepare("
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
        WHERE r.id = ?
    ");
    $stmt->execute([$_GET['id']]);
    $record = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($record) {
        echo json_encode(['success' => true, 'data' => $record]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Registro não encontrado']);
    }
    exit;
}

// POST - Criar registro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class_id = intval($_POST['class_id']);
    $activity_id = intval($_POST['activity_id']);
    $user_id = $_SESSION['user_id'];
    
    if ($class_id <= 0 || $activity_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Turma e atividade são obrigatórias']);
        exit;
    }
    
    // Upload de imagem
    $image_path = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../assets/uploads/';
        $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $file_name = uniqid() . '.' . $file_extension;
        $image_path = 'assets/uploads/' . $file_name;
        
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $file_name)) {
            echo json_encode(['success' => false, 'message' => 'Erro ao fazer upload da imagem']);
            exit;
        }
    }
    
    try {
        // Buscar pontos da atividade
        $stmt = $db->prepare("SELECT points FROM activities WHERE id = ?");
        $stmt->execute([$activity_id]);
        $activity = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$activity) {
            echo json_encode(['success' => false, 'message' => 'Atividade não encontrada']);
            exit;
        }
        
        // Criar registro
        $stmt = $db->prepare("INSERT INTO records (class_id, activity_id, user_id, image_path) VALUES (?, ?, ?, ?)");
        $stmt->execute([$class_id, $activity_id, $user_id, $image_path]);
        
        // Atualizar pontos da turma
        $stmt = $db->prepare("UPDATE classes SET points = points + ? WHERE id = ?");
        $stmt->execute([$activity['points'], $class_id]);
        
        echo json_encode(['success' => true, 'message' => 'Registro criado com sucesso!']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro ao salvar registro: ' . $e->getMessage()]);
    }
    exit;
}

// DELETE - Excluir registro
if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($_GET['id'])) {
    requireAdmin();
    
    try {
        // Buscar registro para remover pontos
        $stmt = $db->prepare("
            SELECT r.class_id, a.points 
            FROM records r 
            JOIN activities a ON r.activity_id = a.id 
            WHERE r.id = ?
        ");
        $stmt->execute([$_GET['id']]);
        $record = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($record) {
            // Remover pontos da turma
            $stmt = $db->prepare("UPDATE classes SET points = points - ? WHERE id = ?");
            $stmt->execute([$record['points'], $record['class_id']]);
        }
        
        // Excluir registro
        $stmt = $db->prepare("DELETE FROM records WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        
        echo json_encode(['success' => true, 'message' => 'Registro excluído com sucesso!']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro ao excluir registro: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Método não permitido']);
?>

