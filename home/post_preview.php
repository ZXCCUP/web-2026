<?php
if (!function_exists('getRelativeTime')) {
    function getRelativeTime($ts)
    {
        if (!$ts) return 'недавно';
        $timestamp = is_string($ts) ? strtotime($ts) : (int)$ts;
        $d = time() - $timestamp;
        if ($d < 60)
            return "только что";
        if ($d < 3600)
            return floor($d / 60) . " мин. назад";
        if ($d < 86400)
            return floor($d / 3600) . " ч. назад";
        if ($d < 604800)
            return floor($d / 86400) . " дн. назад";
        return date('d.m.Y', $timestamp);
    }
}
?>

<article class="post">
    <header class="post__header">
        <div class="post__user">
            <img src="<?= htmlspecialchars($post['avatar']) ?>" alt="<?= htmlspecialchars($post['username']) ?>" class="post__avatar">
            <span class="post__username"><?= htmlspecialchars($post['username']) ?></span>
        </div>
        <?php if (isset($post['has_edit']) && $post['has_edit']): ?>
            <img src="assets/edit.png" alt="Редактировать" class="post__edit-icon">
        <?php endif; ?>
    </header>

    <a href="post.php?id=<?= htmlspecialchars($post['id']) ?>" class="post__link">
        <div class="post__content">
            <img src="<?= htmlspecialchars($post['image']) ?>" alt="Пост пользователя <?= htmlspecialchars($post['username']) ?>"
                class="post__image <?= htmlspecialchars($post['img_modifier'] ?? '') ?>">
        </div>
    </a>

    <footer class="post__footer">
        <div class="post__likes">
            <img src="assets/heart.png" alt="Лайк" class="post__like-icon">
            <span><?= htmlspecialchars($post['likes']) ?></span>
        </div>

        <p class="post__text">
            <?= htmlspecialchars(mb_substr($post['text'], 0, 150)) ?>
            <?php if (!empty($post['text']) && mb_strlen($post['text']) > 150): ?>
                <span class="post__button_type_more">ещё</span>
            <?php endif; ?>
        </p>

        <span class="post__date">
            <?= getRelativeTime($post['created_at']) ?>
        </span>
    </footer>
</article>