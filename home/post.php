<?php
require_once 'C:\Servers\laragon\www\db_connect.php';

$postId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT p.*, u.username, u.avatar 
        FROM post p 
        LEFT JOIN user u ON p.user_id = u.id 
        WHERE p.id = :id";

$postData = $db->fetchOne($sql, ['id' => $postId]);

function getRelativeTime($ts) {
    if (!$ts) return 'недавно';
    $timestamp = is_string($ts) ? strtotime($ts) : (int)$ts;
    $d = time() - $timestamp;
    if ($d < 60) return "только что";
    if ($d < 3600) return floor($d / 60) . " мин. назад";
    if ($d < 86400) return floor($d / 3600) . " ч. назад";
    if ($d < 604800) return floor($d / 86400) . " дн. назад";
    return date('d.m.Y', $timestamp);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $postData ? "Пост " . htmlspecialchars($postData['username']) : "Ошибка" ?></title>
    <link href="home.css" rel="stylesheet">
</head>
<body>
    <nav class="sidebar" aria-label="Основная навигация">
        <ul class="sidebar__list">
            <li class="sidebar__item">
                <a href="index.php" class="sidebar__link">
                    <img src="assets/home.png" alt="Главная" class="sidebar__icon">
                </a>
            </li>
            <li class="sidebar__item">
                <a href="../profile/index.php" class="sidebar__link">
                    <img src="assets/profile.png" alt="Профиль" class="sidebar__icon">
                </a>
            </li>
            <li class="sidebar__item">
                <a href="#" class="sidebar__link">
                    <img src="assets/plus.png" alt="Добавить" class="sidebar__icon">
                </a>
            </li>
        </ul>
    </nav>

    <main class="post-view">
        <a href="index.php" class="back-link">← Назад в ленту</a>

        <?php if ($postData): ?>
            <article class="post">
                <header class="post__header">
                    <div class="post__user">
                        <img src="<?= htmlspecialchars($postData['avatar']) ?>" alt="<?= htmlspecialchars($postData['username']) ?>" class="post__avatar">
                        <span class="post__username"><?= htmlspecialchars($postData['username']) ?></span>
                    </div>
                    <?php if (isset($postData['has_edit']) && $postData['has_edit']): ?>
                        <img src="assets/edit.png" alt="Редактировать" class="post__edit-icon">
                    <?php endif; ?>
                </header>

                <div class="post__content">
                    <img src="<?= htmlspecialchars($postData['image']) ?>" alt="Контент" class="post__image <?= htmlspecialchars($postData['img_modifier'] ?? '') ?>">
                </div>

                <footer class="post__footer">
                    <div class="post__likes">
                        <img src="assets/heart.png" alt="Лайк">
                        <span><?= htmlspecialchars($postData['likes']) ?></span>
                    </div>
                    <p class="post__text"><?= nl2br(htmlspecialchars($postData['text'])) ?></p>
                    <p class="post__date"><?= getRelativeTime($postData['created_at']) ?></p>
                </footer>
            </article>
        <?php else: ?>
            <div class="error-message">
                <h1>Ошибка 404</h1>
                <p>Пост с ID <?= htmlspecialchars($_GET['id'] ?? 'не указан') ?> не найден или указан неверно.</p>
                <a href="index.php" class="back-link">Вернуться на главную</a>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>