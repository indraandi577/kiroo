<?php
header('Content-Type: application/json');
require_once '../controllers/InformasiController.php';
require_once '../controllers/AdminController.php';

$controller = new InformasiController();
$adminController = new AdminController();

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'index';

// Proteksi untuk aksi yang memerlukan login admin
$protectedActions = ['store', 'update', 'delete'];
if (in_array($action, $protectedActions)) {
    if (!$adminController->isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }
}

switch ($action) {
    case 'index':
        $data = $controller->index();
        echo json_encode(['success' => true, 'data' => $data]);
        break;
        
    case 'show':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $data = $controller->show($id);
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            echo json_encode(['success' => false, 'message' => 'ID tidak ditemukan']);
        }
        break;
        
    case 'store':
        $result = $controller->store();
        echo json_encode($result);
        break;
        
    case 'update':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $result = $controller->update($id);
            echo json_encode($result);
        } else {
            echo json_encode(['success' => false, 'message' => 'ID tidak ditemukan']);
        }
        break;
        
    case 'delete':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $result = $controller->delete($id);
            echo json_encode($result);
        } else {
            echo json_encode(['success' => false, 'message' => 'ID tidak ditemukan']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Action tidak valid']);
}
?>
