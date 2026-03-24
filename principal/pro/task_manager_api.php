<?php
// Database configuration
$host = 'localhost';
$dbname = 'principal_tasks';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    $pdo->exec("USE $dbname");
    
    // Create tasks table
    $pdo->exec("CREATE TABLE IF NOT EXISTS tasks (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        due_date DATE NULL,
        priority ENUM('High','Medium','Low') DEFAULT 'Medium',
        weekday ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
        status ENUM('Pending','In Progress','Completed') DEFAULT 'Pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
    
    if($action === 'fetch') {
        $stmt = $pdo->query("SELECT * FROM tasks ORDER BY FIELD(status,'Pending','In Progress','Completed'), FIELD(priority,'High','Medium','Low'), due_date ASC");
        $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        header('Content-Type: application/json');
        echo json_encode($tasks);
        exit;
    }
    
    if($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = isset($_POST['title']) ? $_POST['title'] : '';
        $due_date = !empty($_POST['due_date']) ? $_POST['due_date'] : null;
        $priority = isset($_POST['priority']) ? $_POST['priority'] : 'Medium';
        $weekday = isset($_POST['weekday']) ? $_POST['weekday'] : 'Monday';
        $status = isset($_POST['status']) ? $_POST['status'] : 'Pending';
        
        $stmt = $pdo->prepare("INSERT INTO tasks (title, due_date, priority, weekday, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $due_date, $priority, $weekday, $status]);
        
        echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
        exit;
    }
    
    if($action === 'update_status' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = isset($_POST['id']) ? $_POST['id'] : 0;
        $status = isset($_POST['status']) ? $_POST['status'] : 'Pending';
        
        $stmt = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        
        echo json_encode(['success' => true]);
        exit;
    }
    
    if($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = isset($_POST['id']) ? $_POST['id'] : 0;
        
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        
        echo json_encode(['success' => true]);
        exit;
    }
    
    // If no valid action
    echo json_encode(['error' => 'Invalid action']);
    exit;
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    exit;
}
?>