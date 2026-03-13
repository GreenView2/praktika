<?php
session_start();
require './db.php';

// Проверка авторизации
if (!isset($_SESSION['user_role']) || ($_SESSION['user_role'] !== 'admin' && $_SESSION['user_role'] !== 'client')) {
    echo json_encode(['success' => false, 'error' => 'Не авторизован']);
    exit;
}

// Получаем данные
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['post_id']) || !isset($data['comment'])) {
    echo json_encode(['success' => false, 'error' => 'Нет данных']);
    exit;
}

$post_id = (int)$data['post_id'];
$comment_text = trim($data['comment']);
$user_id = $_SESSION['user_id'];

if (empty($comment_text)) {
    echo json_encode(['success' => false, 'error' => 'Пустой комментарий']);
    exit;
}

try {
    // ИСПРАВЛЕНО: commentsDB вместо comments
    $insert = $pdo->prepare("INSERT INTO commentsDB (post_id, user_id, comment, created_at) VALUES (?, ?, ?, NOW())");
    $insert->execute([$post_id, $user_id, $comment_text]);
    
    $comment_id = $pdo->lastInsertId();
    
    // ИСПРАВЛЕНО: commentsDB и usersDB
    $select = $pdo->prepare("
        SELECT 
            commentsDB.id AS comment_id,
            commentsDB.created_at,
            commentsDB.comment,
            usersDB.name AS author_name
        FROM commentsDB
        JOIN usersDB ON commentsDB.user_id = usersDB.id
        WHERE commentsDB.id = ?
    ");
    $select->execute([$comment_id]);
    $new_comment = $select->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'comment' => $new_comment]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Ошибка БД: ' . $e->getMessage()]);
}
?>