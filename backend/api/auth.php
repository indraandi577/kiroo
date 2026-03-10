<?php
header('Content-Type: application/json');
require_once '../controllers/AdminController.php';

$controller = new AdminController();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $result = $controller->login($username, $password);
            echo json_encode($result);
        }
        break;
        
    case 'logout':
        $result = $controller->logout();
        echo json_encode($result);
        break;
        
    case 'check':
        $isLoggedIn = $controller->isLoggedIn();
        echo json_encode(['success' => true, 'isLoggedIn' => $isLoggedIn]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Action tidak valid']);
}
?>
