<?php
session_start();
require '../db.php';
require 'check_admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int)$_POST['id'];
    $base = $_POST['base'];

    if ($base === 'comment') {
        $stmt = $pdo->prepare("DELETE FROM commentsDB WHERE id = ?");
        $stmt->execute([$id]);
    } 
    if ($base === 'post') {
        $stmt = $pdo->prepare("DELETE FROM commentsDB WHERE post_id = ?");
        $stmt->execute([$id]);

        $stmt = $pdo->prepare("DELETE FROM postsDB WHERE id = ?");
        $stmt->execute([$id]);
    }
    
    header("Location: posts.php");
}
?>
