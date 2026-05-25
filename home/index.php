<?php
require_once 'C:\Servers\laragon\www\db_connect.php';

$sql = "SELECT p.*, u.username, u.avatar 
        FROM post p 
        LEFT JOIN user u ON p.user_id = u.id 
        ORDER BY p.created_at DESC";

$posts = $db->fetchAll($sql);

function getRelativeTime($ts) {
    if (!$ts) return 'недавно';
    $timestamp = is_string($ts) ? strtotime($ts) : (int)$ts;
    $d = time() - $timestamp;
    if ($d < 60) return 'только что';
    if ($d < 3600) return floor($d / 60) . ' мин. назад';
    if ($d < 86400) return floor($d / 3600) . ' ч. назад';
    if ($d < 604800) return floor($d / 86400) . ' дн. назад';
    return date('d.m.Y', $timestamp);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лента</title>
    <link href="home.css" rel="stylesheet">
</head>
<body>
    <nav class="sidebar" aria-label="Основная навигация">
        <ul class="sidebar__list">
            <li class="sidebar__item">
                <a href="#" class="sidebar__link" aria-current="page">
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
    <main class="feed">
        <div class="posts__container">
            <?php foreach ($posts as $post): ?>
                <?php include 'post_preview.php'; ?>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>