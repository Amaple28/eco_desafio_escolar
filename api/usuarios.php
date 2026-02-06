<?php
require_once '../config.php';
requireAdmin();

header('Content-Type: application/json');

$db = getDB();

// DELETE - Excluir usuário
if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID de usuário inválido']);
        exit;
    }
    
    // Impedir autoexclusão
    if (isset($_SESSION['user_id']) && $id === intval($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Você não pode excluir seu próprio usuário.']);
        exit;
    }
    
    try {
        // Verificar se é o último admin
        $stmt = $db->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'Usuário não encontrado']);
            exit;
        }
        
        if ($user['role'] === 'admin') {
            $countAdmins = $db->query("SELECT COUNT(*) AS total FROM users WHERE role = 'admin'")->fetch(PDO::FETCH_ASSOC)['total'];
            if (intval($countAdmins) <= 1) {
                echo json_encode(['success' => false, 'message' => 'Não é possível excluir o último administrador.']);
                exit;
            }
        }
        
    // Desvincular turmas deste usuário, se for professor responsável
    $stmt = $db->prepare("UPDATE classes SET teacher_id = NULL WHERE teacher_id = ?");
    $stmt->execute([$id]);

    // Excluir usuário
        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        
        echo json_encode(['success' => true, 'message' => 'Usuário excluído com sucesso!']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro ao excluir usuário: ' . $e->getMessage()]);
    }
    exit;
}

// POST - Alterar permissão do usuário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = intval($_POST['user_id']);
    $role = $_POST['role'];
    
    if (!in_array($role, ['professor', 'admin'])) {
        echo json_encode(['success' => false, 'message' => 'Permissão inválida']);
        exit;
    }
    
    try {
        $stmt = $db->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->execute([$role, $user_id]);
        
        $role_name = $role === 'admin' ? 'Administrador' : 'Professor';
        echo json_encode(['success' => true, 'message' => "Permissão alterada para {$role_name} com sucesso!"]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro ao alterar permissão: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Método não permitido']);
?>

