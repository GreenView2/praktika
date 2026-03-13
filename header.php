<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm py-2 mb-4">
    <div class="container">
        <!-- Бренд -->
        <span class="navbar-brand fw-bold fs-4">Мой Проект</span>
        
        <!-- Кнопка для мобильного меню (на всякий случай) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Навигационные ссылки -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    
                    <!-- Админка -->
                    <?php if ($_SESSION['user_role'] === 'admin'): ?>
                        <li class="nav-item me-2">
                            <a href="./admin/posts.php" class="btn btn-danger btn-sm">Админка</a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Выход -->
                    <li class="nav-item">
                        <a href="logout.php" class="btn btn-outline-dark btn-sm">Выйти</a>
                    </li>
                    
                <?php else: ?>
                    
                    <!-- Вход -->
                    <li class="nav-item">
                        <a href="login.php" class="btn btn-primary btn-sm">Войти</a>
                    </li>
                    
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container">
    <!-- Контент -->