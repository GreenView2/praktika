<?php
require 'check_admin.php';
require '../db.php';
session_start();

try {
    $sql = "
        SELECT 
            postsDB.id AS post_id,
            postsDB.created_at,
            postsDB.title,
            postsDB.img,
            usersDB.name AS author_name
        FROM postsDB
        JOIN usersDB ON postsDB.user_id = usersDB.id
        ORDER BY postsDB.created_at DESC
    ";
    
    $stmt = $pdo->query($sql);
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Ошибка при загрузке заказов: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление постами</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container-fluid py-4">
    <!-- Кнопка создания -->
    <div class="text-end mb-3">
        <a href="./add_post.php" class="btn btn-success">
            + Создать пост
        </a>
    </div>
    
    <!-- Таблица -->
    <div class="card shadow">
        <div class="card-body p-0">
            <table class="table table-hover table-bordered mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Изображение</th>
                        <th>Заголовок</th>
                        <th>Автор</th>
                        <th>Дата</th>
                        <th style="width: 200px;">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td class="fw-bold"><?= $order['post_id'] ?></td>
                        <td>
                            <?php if (!empty($order['img'])): ?>
                                <img src="<?= htmlspecialchars($order['img']) ?>" 
                                     width="50" height="50" 
                                     class="rounded" 
                                     style="object-fit: cover;">
                            <?php else: ?>
                                <span class="badge bg-secondary">нет</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($order['title']) ?></td>
                        <td><?= htmlspecialchars($order['author_name']) ?></td>
                        <td><?= htmlspecialchars($order['created_at']) ?></td>
                        <td>
                            <div class="d-flex gap-1">
                                <!-- Комментарии -->
                                <a href="coments.php?id=<?= $order['post_id'] ?>" 
                                   class="btn btn-sm btn-info" 
                                   title="Комментарии">
                                    💬
                                </a>
                                
                                <!-- Редактировать -->
                                <a href="edit_post.php?id=<?= $order['post_id'] ?>" 
                                   class="btn btn-sm btn-warning"
                                   title="Редактировать">
                                    ✏️
                                </a>
                                
                                <!-- Удалить (исправлено: post_id вместо order_id) -->
                                <form action="delete.php" 
                                      method="POST" 
                                      onsubmit="return confirm('Вы уверены?');"
                                      class="d-inline">
                                    <input type="hidden" name="id" value="<?= $order['post_id'] ?>">
                                    <input type="hidden" name="base" value="post">
                                    <button type="submit" 
                                            class="btn btn-sm btn-danger"
                                            title="Удалить">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>