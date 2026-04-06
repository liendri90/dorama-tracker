<div>
    <?php if (isset($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php else: ?>
        <div style="display: flex; gap: 30px;">
            <div style="flex: 0 0 300px;">
                <div style="height: 400px; background-size: cover; background-position: center; background-image: url('<?= htmlspecialchars($drama['poster_url']) ?>'); border-radius: 10px;"></div>
            </div>
            <div style="flex: 1;">
                <h1><?= htmlspecialchars($drama['title']) ?></h1>
                <p><strong>Страна:</strong> <?= htmlspecialchars($drama['country']) ?></p>
                <p><strong>Год:</strong> <?= $drama['year'] ?></p>
                <p><strong>Эпизодов:</strong> <?= $drama['episodes'] ?></p>
                <p><strong>Рейтинг:</strong> ★ <?= $drama['avg_rating'] ?></p>
                <p><strong>Описание:</strong> <?= htmlspecialchars($drama['description']) ?></p>

                <?php if ($currentUser): ?>
                    <form method="POST" action="/my-list/add" style="margin-top: 20px;">
                        <input type="hidden" name="drama_id" value="<?= $drama['id'] ?>">
                        <button type="submit" class="btn">Добавить в мой список</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <div style="margin-top: 40px;">
            <h2>Отзывы</h2>
            <?php foreach ($reviews as $review): ?>
                <div style="background: white; padding: 15px; margin-bottom: 15px; border-radius: 10px;">
                    <strong><?= htmlspecialchars($review['username']) ?></strong> ★ <?= $review['rating'] ?>
                    <p><?= htmlspecialchars($review['content']) ?></p>
                    <small><?= $review['created_at'] ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>