<?php
require_once '../config.php';
requireLogin();

header('Content-Type: application/json');

$db = getDB();

// GET - Buscar atividade específica
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $stmt = $db->prepare("SELECT * FROM activities WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $activity = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($activity) {
        echo json_encode(['success' => true, 'data' => $activity]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Atividade não encontrada']);
    }
    exit;
}

// POST - Criar ou atualizar atividade
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) && !empty($_POST['id']) ? $_POST['id'] : null;
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $points = intval($_POST['points']);
    
    if (empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Nome é obrigatório']);
        exit;
    }
    
    try {
        if ($id) {
            // Atualizar
            if (isAdmin()) {
                // Admin pode alterar pontuação
                if ($points <= 0) {
                    echo json_encode(['success' => false, 'message' => 'Pontuação inválida']);
                    exit;
                }
                $stmt = $db->prepare("UPDATE activities SET name = ?, description = ?, points = ? WHERE id = ?");
                $stmt->execute([$name, $description, $points, $id]);
            } else {
                // Professor não pode alterar pontuação de atividade já criada
                $stmt = $db->prepare("UPDATE activities SET name = ?, description = ? WHERE id = ?");
                $stmt->execute([$name, $description, $id]);
            }
            echo json_encode(['success' => true, 'message' => 'Atividade atualizada com sucesso!']);
        } else {
            // Criar
            if ($points <= 0) {
                echo json_encode(['success' => false, 'message' => 'Pontuação inválida']);
                exit;
            }
            $stmt = $db->prepare("INSERT INTO activities (name, description, points) VALUES (?, ?, ?)");
            $stmt->execute([$name, $description, $points]);
            echo json_encode(['success' => true, 'message' => 'Atividade criada com sucesso!']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro ao salvar atividade: ' . $e->getMessage()]);
    }
    exit;
}

// DELETE - Excluir atividade
if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($_GET['id'])) {
    requireAdmin();
    
    try {
        $stmt = $db->prepare("DELETE FROM activities WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        echo json_encode(['success' => true, 'message' => 'Atividade excluída com sucesso!']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro ao excluir atividade: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Método não permitido']);
?>

