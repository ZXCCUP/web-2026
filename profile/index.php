<?php
require_once 'C:\Servers\laragon\www\db_connect.php';
$userId = 1;

$userSql = "SELECT * FROM user WHERE id = :id";
$user = $db->fetchOne($userSql, ['id' => $userId]);

$gridSql = "SELECT src, alt FROM user_grid_items WHERE user_id = :user_id ORDER BY sort_order";
$grid_items = $db->fetchAll($gridSql, ['user_id' => $userId]);

$gridCountSql = "SELECT COUNT(*) as count FROM user_grid_items WHERE user_id = :user_id";
$gridCount = $db->fetchOne($gridCountSql, ['user_id' => $userId]);

if (!$user) {
    die("Пользователь не найден");
}

$user['posts_count'] = $gridCount['count'] ?? 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль <?= htmlspecialchars($user['username']) ?></title>
    <link href="profile.css" rel="stylesheet">
</head>
<body>
    <nav class="sidebar" aria-label="Основная навигация">
        <ul class="sidebar__list">
            <li class="sidebar__item">
                <a href="../home/index.php" class="sidebar__link">
                    <img src="assets/home.png" alt="Главная" class="sidebar__icon">
                </a>
            </li>
            <li class="sidebar__item">
                <a href="#" class="sidebar__link" aria-current="page">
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
    <main class="content">
        <section class="profile">
            <div class="profile__info">
                <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="<?= htmlspecialchars($user['username']) ?>" class="profile__avatar">
                <h1 class="profile__name"><?= htmlspecialchars($user['username']) ?></h1>
                <p class="profile__bio"><?= nl2br(htmlspecialchars($user['bio'] ?? '')) ?></p>
                
                <div class="profile__stats">
                    <img src="assets/grid_icon.png" alt="Иконка сетки" class="profile__stats-icon">
                    <span class="profile__posts-count"><?= htmlspecialchars($user['posts_count']) ?> постов</span>
                </div>
            </div>
            <div class="grid">
                <?php if (!empty($grid_items)): ?>
                    <?php foreach ($grid_items as $item): ?>
                        <div class="grid__item">
                            <img src="<?= htmlspecialchars($item['src']) ?>" alt="<?= htmlspecialchars($item['alt']) ?>" class="grid__image" loading="lazy">
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="grid__empty">
                        <p>Нет фото в сетке</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>