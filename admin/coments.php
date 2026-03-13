<?php
session_start();
require '../db.php';

$id = (int)$_GET['id'];

try {
    $sql = "
        SELECT 
            commentsDB.id AS comment_id,
            commentsDB.created_at,
            commentsDB.comment,
            usersDB.name AS author_name
        FROM commentsDB
        JOIN usersDB ON commentsDB.user_id = usersDB.id
        WHERE commentsDB.post_id = :post_id
        ORDER BY commentsDB.created_at DESC
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['post_id' => $id]);
    $comments = $stmt->fetchAll();
    
} catch (PDOException $e) {
    die("Ошибка: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Комментарии</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="d-flex justify-content-between mb-4">
        <h3>Комментарии</h3>
        <a href="posts.php" class="btn btn-primary">← Назад</a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                Все комментарии 
                <span class="badge bg-secondary"><?= count($comments) ?></span>
            </h5>
        </div>
        <div class="card-body">
            <?php foreach ($comments as $comment): ?>
                <div class="border-bottom mb-3 pb-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong><?= htmlspecialchars($comment['author_name']) ?></strong>
                            <small class="text-muted ms-2"><?= htmlspecialchars($comment['created_at']) ?></small>
                        </div>
                        <form action="delete.php" method="POST" class="d-inline">
                            <input type="hidden" name="id" value="<?= $comment['comment_id'] ?>">
                            <input type="hidden" name="base" value="comment">
                            <button type="submit" class="btn btn-danger btn-sm" 
                                    onclick="return confirm('Вы уверены?')">
                                Удалить
                            </button>
                        </form>
                    </div>
                    <p class="mt-2 mb-0"><?= nl2br(htmlspecialchars($comment['comment'])) ?></p>
                </div>
            <?php endforeach; ?>
            
            <?php if (empty($comments)): ?>
                <p class="text-center text-muted my-4">Пока нет комментариев</p>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>