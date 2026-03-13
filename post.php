<?php
session_start();
require './db.php';

$id = (int)$_GET['id'];
$sql = "
        SELECT 
            postsDB.id AS post_id,
            postsDB.created_at,
            postsDB.title,
            postsDB.img,
            usersDB.name AS author_name
        FROM postsDB
        JOIN usersDB ON postsDB.user_id = usersDB.id
        WHERE postsDB.id = ?
        ORDER BY postsDB.created_at DESC
    ";
// Получаем пост
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$post = $stmt->fetch(); // Переименовал в $post для единообразия

if (!$post) {
    die('Пост не найден');
}
// Получаем комментарии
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

include 'header.php';
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Карточка поста -->
            <div class="card shadow-sm mb-4">
                <?php if (!empty($post['img'])): ?>
                    <img src="<?= 'admin/' . h($post['img']) ?>" 
                         alt="Post image" 
                         class="card-img-top">
                <?php endif; ?>
                <div class="card-body">
                    <h1 class="card-title h2 mb-3"><?=h($post['title'])?></h1>
                    <div class="d-flex justify-content-between align-items-center mb-3 text-muted small">
                        <span><i class="bi bi-person-circle me-1"></i><?=h($post['author_name'])?></span>
                        <span><i class="bi bi-calendar3 me-1"></i><?=h($post['created_at'])?></span>
                    </div>
                    <p class="card-text fs-5"><?=nl2br(h($post['text']))?></p>
                    <div class="d-flex justify-content-end mt-3">
                        <button onclick="toggleLike(this)" 
                                class="btn btn-outline-danger d-flex align-items-center gap-2"
                                style="transition: all 0.3s;">
                            <span style="font-size:20px;">❤️</span>
                            <span class="likes-count fw-bold">0</span>
                        </button>
                    </div>
                </div>
            </div>
            <!-- Форма комментария -->
            <?php if (isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'admin' || $_SESSION['user_role'] === 'client')): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Оставить комментарий</h5>
                        <textarea id="commentText" 
                                  class="form-control mb-3" 
                                  rows="3" 
                                  placeholder="Ваш комментарий..."></textarea>
                        <button onclick="sendComment()" class="btn btn-primary">Отправить</button>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-info mb-4">
                    <a href="login.php" class="alert-link">Войдите</a>, чтобы комментировать
                </div>
            <?php endif; ?>
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="card-title h5 mb-3">
                    Комментарии (<span id="commentCount" class="badge bg-secondary"><?=count($comments)?></span>)
                </h3>
                <div id="commentsList">
                    <?php foreach ($comments as $comment): ?>
                        <div class="border-bottom pb-3 mb-3" data-comment-id="<?= $comment['comment_id'] ?>">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <b class="text-primary"><?=htmlspecialchars($comment['author_name'])?></b>
                                <small class="text-muted"><?=htmlspecialchars($comment['created_at'])?></small>
                            </div>
                            <p class="mb-2"><?=nl2br(htmlspecialchars($comment['comment']))?></p>
                            <div class="d-flex justify-content-end">
                                <button onclick="toggleCommentLike(this, <?= $comment['comment_id'] ?>)" 
                                        class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1 comment-like-btn"
                                        style="transition: all 0.3s;">
                                    <span style="font-size:16px;">👍</span>
                                    <span class="comment-likes-count fw-bold" data-comment-id="<?= $comment['comment_id'] ?>">0</span>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php if (empty($comments)): ?>
                            <p class="text-muted text-center mb-0">Пока нет комментариев</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script>
let postLikes = localStorage.getItem('post_likes') ? 
                JSON.parse(localStorage.getItem('post_likes')) : {};

let postId = <?= $id ?>;
let likeButton = document.querySelector('button[onclick="toggleLike(this)"]');
let likesCount = likeButton.querySelector('.likes-count');

function loadPostLikeState() {
    if (!postLikes[postId]) {
        postLikes[postId] = { count: 0, liked: false };
    }
    likesCount.textContent = postLikes[postId].count;
    if (postLikes[postId].liked) {
        likeButton.classList.remove('btn-outline-danger');
        likeButton.classList.add('btn-danger');
    } else {
        likeButton.classList.remove('btn-danger');
        likeButton.classList.add('btn-outline-danger');
    }
}

loadPostLikeState();

function toggleLike(btn) {
    if (!postLikes[postId]) {
        postLikes[postId] = { count: 0, liked: false };
    }
    let countSpan = btn.querySelector('.likes-count');
    if (postLikes[postId].liked) {
        postLikes[postId].count -= 1;
        postLikes[postId].liked = false;
        btn.classList.remove('btn-danger');
        btn.classList.add('btn-outline-danger');
    } else {
        postLikes[postId].count += 1;
        postLikes[postId].liked = true;
        btn.classList.remove('btn-outline-danger');
        btn.classList.add('btn-danger');
    }
    countSpan.textContent = postLikes[postId].count;
    localStorage.setItem('post_likes', JSON.stringify(postLikes));
}

let commentLikes = localStorage.getItem('comment_likes') ? 
                   JSON.parse(localStorage.getItem('comment_likes')) : {};

function loadAllCommentLikes() {
    document.querySelectorAll('.comment-like-btn').forEach(btn => {
        let commentId = btn.getAttribute('onclick').match(/\d+/)[0];
        let countSpan = btn.querySelector('.comment-likes-count');
        if (!commentLikes[commentId]) {
            commentLikes[commentId] = { count: 0, liked: false };
        }
        countSpan.textContent = commentLikes[commentId].count;
        if (commentLikes[commentId].liked) {
            btn.classList.remove('btn-outline-primary');
            btn.classList.add('btn-primary');
        } else {
            btn.classList.remove('btn-primary');
            btn.classList.add('btn-outline-primary');
        }
    });
}

function toggleCommentLike(btn, commentId) {
    if (!commentLikes[commentId]) {
        commentLikes[commentId] = { count: 0, liked: false };
    }
    let countSpan = btn.querySelector('.comment-likes-count');
    if (commentLikes[commentId].liked) {
        commentLikes[commentId].count -= 1;
        commentLikes[commentId].liked = false;
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-outline-primary');
    } else {
        commentLikes[commentId].count += 1;
        commentLikes[commentId].liked = true;
        btn.classList.remove('btn-outline-primary');
        btn.classList.add('btn-primary');
    }
    countSpan.textContent = commentLikes[commentId].count;
    localStorage.setItem('comment_likes', JSON.stringify(commentLikes));
}
loadAllCommentLikes();

function sendComment() {
    let text = document.getElementById('commentText').value;
    if (!text.trim()) {
        alert('Введите текст комментария');
        return;
    }
    fetch('add_comment.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            post_id: postId,
            comment: text
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            let commentsDiv = document.getElementById('commentsList');
            let newComment = `
                <div class="border-bottom pb-3 mb-3" data-comment-id="${data.comment.comment_id}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <b class="text-primary">${data.comment.author_name}</b>
                        <small class="text-muted">${data.comment.created_at}</small>
                    </div>
                    <p class="mb-2">${data.comment.comment.replace(/\n/g, '<br>')}</p>
                    <div class="d-flex justify-content-end">
                        <button onclick="toggleCommentLike(this, ${data.comment.comment_id})" 
                                class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1 comment-like-btn">
                            <span style="font-size:16px;">👍</span>
                            <span class="comment-likes-count fw-bold">0</span>
                        </button>
                    </div>
                </div>
            `;
            commentLikes[data.comment.comment_id] = { count: 0, liked: false };
            if (commentsDiv.children.length === 1 && commentsDiv.children[0].tagName === 'P') {
                commentsDiv.innerHTML = newComment;
            } else {
                commentsDiv.innerHTML = newComment + commentsDiv.innerHTML;
            }
            
            document.getElementById('commentText').value = '';
            document.getElementById('commentCount').textContent = 
                parseInt(document.getElementById('commentCount').textContent) + 1;
            
            alert('Комментарий добавлен!');
        } else {
            alert('Ошибка: ' + data.error);
        }
    })
    .catch(error => {
        alert('Ошибка при отправке');
    });
}
</script>

<?php include 'footer.php'; ?>