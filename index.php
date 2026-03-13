<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Проверка существования файла db.php
if (!file_exists('./db.php')) {
    die('Файл db.php не найден!');
}

require './db.php';

// Проверка подключения к БД
if (!isset($pdo)) {
    die('Переменная $pdo не определена в db.php');
}
// Пагинация
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;


$total_stmt = $pdo->query("SELECT COUNT(*) FROM postsDB");
$total_rows = $total_stmt->fetchColumn();
$total_pages = ceil($total_rows / $limit);


try {
    $sql = "
        SELECT 
            postsDB.id AS post_id,
            postsDB.created_at,
            postsDB.text,
            postsDB.title,
            postsDB.img,
            usersDB.name AS author_name
        FROM postsDB
        JOIN usersDB ON postsDB.user_id = usersDB.id
        ORDER BY postsDB.created_at DESC
        LIMIT $limit OFFSET $offset
    ";
    
    $stmt = $pdo->query($sql);
    $postsDB = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Ошибка при загрузке заказов: " . $e->getMessage());
}

function createPriview($text, $limit) {
    if (mb_strlen($text) <= $limit){
        return $text;
    }
    $preview = mb_substr($text, 0, $limit);
    $lustSpace = mb_strrpos($preview, ' ');
    if ($lustSpace !== false) {
    $preview = mb_substr($preview,0, $lustSpace);
    }
    return $preview . '...';
}
include 'header.php';
?>

<div class="container py-4">
    <div class="row g-4">
        <?php foreach ($postsDB as $post): ?>
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="row g-0">
                        <!-- Изображение слева -->
                        <div class="col-md-4">
                            <img src="<?= 'admin/' . h($post['img']) ?>" 
                                 class="img-fluid rounded-start h-100" 
                                 alt="..."
                                 style="object-fit: cover;">
                        </div>
                        
                        <!-- Контент справа -->
                        <div class="col-md-8">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h2 class="card-title h6 mb-0"><?= h($post['author_name']) ?></h2>
                                    <small class="text-muted"><?= h($post['created_at']) ?></small>
                                </div>
                                
                                <a href="post.php?id=<?= $post['id'] ?>" class="text-decoration-none">
                                    <h1 class="card-title h5"><?= h($post['title']) ?></h1>
                                </a>
                                
                                <p class="card-text small"><?= createPriview(h($post['text']), 200) ?></p>
                                
                                <a href="post.php?id=<?= $post['post_id'] ?>" class="btn btn-primary btn-sm">
                                    Читать далее
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Пагинация -->
    <?php if ($total_pages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>