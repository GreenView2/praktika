<?php
session_start();
require './db.php';

if ($_SERVER['REQUEST_METHOD'] ==='POST'){
    $email =$_POST['email'];
    $pass = $_POST['pass'];
    $passCon = $_POST['passwordConfirm'];
    if ($pass !== $passCon) {
        $errorMsg = "Пароли не совпадают!";
    }
    $stmt = $pdo->prepare("SELECT * FROM usersDB WHERE email =  ? ");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($pass, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        header("Location: index.php");
        exit;
    } else {
        echo "Неверный логин или пароль";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Вход</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
           <div class="col-md-6 col-lg-5">
               <div class="card shadow-lg border-0">
                    <div class="card-body p-4">
                        <h2 class="text-center mb-4 text-primary">Вход</h2>
                        <form method="POST" action="login.php">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email адрес</label>
                                <input type="email" name="email" 
                                       class="form-control form-control-lg"
                                       placeholder="example@mail.com" 
                                       required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Пароль</label>
                                <input type="password" name="pass" 
                                       class="form-control form-control-lg"
                                       placeholder="Придумайте пароль" 
                                       required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Повторить пароль</label>
                                <input type="password" name="passwordConfirm" 
                                       class="form-control form-control-lg"
                                       placeholder="Повторите пароль" 
                                       required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-3 mb-3">
                                войти
                            </button>
                        </form>
                        <p class="text-center mt-3 mb-0">
                                Еще нет аккаунта? <a href="register.php" class="text-decoration-none">Зарегестрироваться</a>
                            </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'footer.php' ?>