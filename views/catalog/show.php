<?php
use DoramaTracker\Helpers\FlagHelper;
?>

<div>
    <?php if (isset($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php else: ?>
        <div style="display: flex; gap: 30px;">
            <div style="flex: 0 0 300px;">
                <div style="height: 400px; background-size: cover; background-position: center; background-image: url('<?= htmlspecialchars($drama['poster_url'] ?? '/images/default-poster.jpg') ?>'); border-radius: 10px;"></div>
            </div>
            <div style="flex: 1;">
                <h1><?= htmlspecialchars($drama['title']) ?></h1>
                <p><strong>Страна:</strong> <?= FlagHelper::getFlag($drama['country_flag']) ?> <?= htmlspecialchars($drama['country']) ?></p>
                <p><strong>Год:</strong> <?= $drama['year'] ?? '-' ?></p>
                <p><strong>Эпизодов:</strong> <?= $drama['episodes'] ?></p>
                <p><strong>Рейтинг:</strong> ★ <?= number_format($drama['avg_rating'] ?? 0, 1) ?></p>
                <p><strong>Описание:</strong> <?= nl2br(htmlspecialchars($drama['description'] ?? '')) ?></p>

                <?php if ($currentUser): ?>
                    <form method="POST" action="/my-list/add" style="margin-top: 20px;">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                        <input type="hidden" name="drama_id" value="<?= $drama['id'] ?>">
                        <button type="submit" class="btn">Добавить в мой список</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Форма добавления отзыва -->
        <?php if ($canReview && !$userReview): ?>
            <div style="margin-top: 40px; background: white; padding: 20px; border-radius: 10px;">
                <h2>Оставить отзыв</h2>
                <form method="POST" action="/catalog/<?= $drama['id'] ?>/review">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                    <div style="margin-bottom: 15px;">
                        <label>Оценка (1-10):</label>
                        <select name="rating" required style="margin-left: 10px; padding: 5px;">
                            <option value="">Выберите</option>
                            <?php for ($i = 1; $i <= 10; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?> / 10</option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label>Ваш отзыв:</label>
                        <textarea name="content" rows="4" required style="width: 100%; padding: 10px; margin-top: 5px;"></textarea>
                    </div>
                    <button type="submit" class="btn">Отправить отзыв</button>
                </form>
            </div>
        <?php elseif ($userReview): ?>
            <div style="margin-top: 40px; background: #e8f4f8; padding: 15px; border-radius: 10px;">
                <p>Вы уже оставили отзыв на эту дораму. Спасибо!</p>
            </div>
        <?php endif; ?>

        <!-- Список отзывов -->
        <div style="margin-top: 40px;">
            <h2>Отзывы пользователей (<?= count($reviews) ?>)</h2>
            <?php if (empty($reviews)): ?>
                <p>Пока нет отзывов. Будьте первым!</p>
            <?php else: ?>
                <?php foreach ($reviews as $review): ?>
                    <div style="background: white; padding: 15px; margin-bottom: 15px; border-radius: 10px;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <strong><?= htmlspecialchars($review['username']) ?></strong>
                            <span>★ <?= $review['rating'] ?>/10</span>
                        </div>
                        <p style="margin: 10px 0;"><?= nl2br(htmlspecialchars($review['content'])) ?></p>
                        <small style="color: #666;"><?= date('d.m.Y H:i', strtotime($review['created_at'])) ?></small>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>