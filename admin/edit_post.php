<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Проверяем существование файлов
$required_files = [
    'check_admin.php' => __DIR__ . '/check_admin.php',
    '../db.php' => __DIR__ . '/../db.php'
];

foreach ($required_files as $name => $path) {
    if (!file_exists($path)) {
        die("Файл не найден: $name (путь: $path)");
    }
}

require 'check_admin.php';
require '../db.php';

$errorMsg = '';
$successMsg = '';

// Получаем ID поста из GET параметра
$post_id = (int)$_GET['id'];

// Получаем данные поста для редактирования
$stmt = $pdo->prepare("SELECT * FROM postsDB WHERE id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

// Если пост не найден
if (!$post) {
    die('Пост не найден');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $text = trim($_POST['text']);

    if (empty($title) || empty($text)){
        $errorMsg = 'Заполни все поля!';
    } else {
        $imagePath = $post['img']; // По умолчанию оставляем старое изображение
        
        // Обработка нового изображения (если загружено)
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/';
            
            // Создаем папку, если её нет
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $fileName = time() . '_' . uniqid() . '.' . $extension;
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                // Удаляем старое изображение (опционально)
                if (!empty($post['img']) && file_exists($uploadDir . basename($post['img']))) {
                    unlink($uploadDir . basename($post['img']));
                }
                $imagePath = 'uploads/' . $fileName;
            } else {
                $errorMsg = 'Ошибка при загрузке файла';
            }
        }
        
        if (empty($errorMsg)) {
            // Убрана лишняя запятая перед WHERE
            $sql = "UPDATE postsDB SET title = :title, text = :text, img = :img WHERE id = :id";
            $stmt = $pdo->prepare($sql);

            try {
                $stmt->execute([
                    ':id' => $post_id,
                    ':title' => $title,
                    ':text' => $text,
                    ':img' => $imagePath,
                ]);
                $successMsg = 'Пост успешно обновлен!';
                
                // Обновляем данные поста для отображения
                $post['title'] = $title;
                $post['text'] = $text;
                $post['img'] = $imagePath;
                
            } catch (PDOException $e) {
                $errorMsg = 'Ошибка базы данных: ' . $e->getMessage();
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактирование поста</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <?php if ($errorMsg): ?>
                <div class="alert alert-danger"><?= h($errorMsg) ?></div>
            <?php endif; ?>
            
            <?php if ($successMsg): ?>
                <div class="alert alert-success"><?= h($successMsg) ?></div>
            <?php endif; ?>
            
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Редактирование поста #<?= $post['id'] ?></h4>
                </div>
                <div class="card-body">
                    
                    <!-- Исправлен action - добавляем post_id -->
                    <form method="POST" action="edit_post.php?id=<?= $post['id'] ?>" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Заголовок</label>
                            <input type="text" 
                                   name="title" 
                                   class="form-control" 
                                   value="<?= h($post['title']) ?>"
                                   required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Текст</label>
                            <textarea name="text" 
                                      class="form-control" 
                                      rows="10" 
                                      required><?= h($post['text']) ?></textarea>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Изображение</label>
                            <?php if (!empty($post['img'])): ?>
                                <div class="mb-2">
                                    <p>Текущее изображение:</p>
                                    <img src="<?= h($post['img']) ?>" 
                                         style="max-height: 200px;" 
                                         class="img-thumbnail mb-2">
                                </div>
                            <?php endif; ?>
                            <input type="file" 
                                   name="image" 
                                   class="form-control" 
                                   accept="image/jpeg,image/png,image/gif">
                            <small class="text-muted">Оставьте пустым, чтобы не менять изображение</small>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                            <a href="posts.php" class="btn btn-secondary">Отмена</a>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>