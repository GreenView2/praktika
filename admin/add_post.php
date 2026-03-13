<?php
require 'check_admin.php';
require '../db.php';
session_start();

$errorMsg = '';
$successMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $text = trim($_POST['text']);
    if (empty($title) || empty($text)){
        $errorMsg = 'Заполни все поля!';
    } else {
        $imagePath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $fileName = time() . '_' . uniqid() . '.' . $extension;
            $targetPath = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = 'uploads/' . $fileName;
            } else {
                $errorMsg = 'Ошибка при сохранении файла. Проверьте права на папку uploads.';
            }
        } else {
            switch ($_FILES['image']['error']) {
                case UPLOAD_ERR_INI_SIZE:
                case UPLOAD_ERR_FORM_SIZE:
                    $errorMsg = 'Файл слишком большой';
                    break;
                case UPLOAD_ERR_NO_FILE:
                    $errorMsg = 'Выберите файл для загрузки';
                    break;
                default:
                    $errorMsg = 'Ошибка при загрузке файла';
            }
        }
        if (empty($errorMsg) && $imagePath) {
            $sql = "INSERT INTO postsDB (user_id, title, text, img, created_at) 
                    VALUES (:id, :title, :text, :img, NOW())";
            $stmt = $pdo->prepare($sql);
            try {
                $stmt->execute([
                    ':id' => $_SESSION['user_id'],
                    ':title' => $title,
                    ':text' => $text,
                    ':img' => $imagePath,
                ]);
                $successMsg = 'Пост успешно создан!';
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
    <title>Создание поста</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <?php if ($errorMsg): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
            <?php endif; ?>
            
            <?php if ($successMsg): ?>
                <div class="alert alert-success"><?= htmlspecialchars($successMsg) ?></div>
            <?php endif; ?>
            
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">➕ Создание нового поста</h4>
                </div>
                <div class="card-body">
                    
                    <form method="POST" action="add_post.php" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Заголовок</label>
                            <input type="text" 
                                   name="title" 
                                   class="form-control form-control-lg" 
                                   placeholder="Введите заголовок поста"
                                   required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Текст</label>
                            <textarea name="text" 
                                      class="form-control" 
                                      rows="6" 
                                      placeholder="Ваш текст..." 
                                      required></textarea>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Изображение</label>
                            <input type="file" 
                                   name="image" 
                                   class="form-control" 
                                   accept="image/jpeg,image/png,image/gif"
                                   required>
                            <small class="text-muted">Выберите изображение для поста (JPG, PNG, GIF)</small>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                Опубликовать
                            </button>
                        </div>
                        
                    </form>
                    
                </div>
                <div class="card-footer text-muted">
                    <a href="posts.php" class="btn btn-sm btn-outline-secondary">← Назад</a>
                </div>
            </div>
            
        </div>
    </div>
</div>

</body>
</html>