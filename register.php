<?php
session_start();
require './db.php';

$errorMsg = '';
$successMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['mail']);
    $userName = trim($_POST['userName']);
    $pass = $_POST['pass'];
    $passCon = $_POST['passwordConfirm'];

    if (empty($email) || empty($userName) || empty($pass) || empty($passCon)){
        $errorMsg .= 'Заполни все поля!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = "Некорректный формат Email!";
    } elseif ($pass !== $passCon) {
        $errorMsg = "Пароли не совпадают!";
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usersDB (email, password, role, name) VALUES (:email, :hash, 'client', :name)";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute([
                ':email' => $email,
                ':hash' => $hash,
                ':name' => $userName,
            ]);
            header("Location: login.php");
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $errorMsg = "Такой email уже зарегистрирован.";
            } else {
                $errorMsg = "Ошибка БД: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Регистрация</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
           <div class="col-md-6">
               <div class="card shadow-lg border-0">
                    <div class="card-body p-4">
                        <h2 class="text-center mb-4 text-primary">Регистрация</h2>
                        <form method="POST" action="register.php">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Имя</label>
                                <input type="text" name="userName" class="form-control form-control-lg" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email адрес</label>
                                <input type="email" name="mail" class="form-control form-control-lg" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Пароль</label>
                                <input type="password" name="pass" class="form-control form-control-lg" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Повторить пароль</label>
                                <input type="password" name="passwordConfirm" class="form-control form-control-lg" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-3">Отправить</button>
                            <p class="text-center mt-3 mb-0">
                                Уже есть аккаунт? <a href="login.php" class="text-decoration-none">Войти</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
<?php include 'footer.php' ?>