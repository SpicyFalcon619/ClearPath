<?php
require_once __DIR__ . '/../includes/auth.php';

if (!is_logged_in() || current_user_role() !== 'student') {
    http_response_code(401);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ds_id = (int)($_POST['ds_id'] ?? 0);
    
    if ($ds_id) {
        $stmt = $pdo->prepare("UPDATE department_status ds JOIN applications a ON ds.application_id = a.id SET ds.unread_student_updates = 0 WHERE ds.id = ? AND a.user_id = ?");
        $stmt->execute([$ds_id, $_SESSION['user_id']]);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid ID']);
    }
}
