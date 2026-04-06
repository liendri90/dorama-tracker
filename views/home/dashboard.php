<div>
    <h1>Добро пожаловать, <?= htmlspecialchars($user['username']) ?>!</h1>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 30px 0;">
        <div style="background: white; padding: 20px; border-radius: 10px; text-align: center;">
            <h3>Просмотрено</h3>
            <p style="font-size: 32px; font-weight: bold;"><?= $stats['total_watched'] ?></p>
            <p>дорам</p>
        </div>
        <div style="background: white; padding: 20px; border-radius: 10px; text-align: center;">
            <h3>Эпизодов</h3>
            <p style="font-size: 32px; font-weight: bold;"><?= $stats['total_episodes'] ?></p>
            <p>просмотрено</p>
        </div>
        <div style="background: white; padding: 20px; border-radius: 10px; text-align: center;">
            <h3>Средний рейтинг</h3>
            <p style="font-size: 32px; font-weight: bold;"><?= $stats['average_rating'] ?></p>
            <p>из 10</p>
        </div>
    </div>

    <h2>Недавно добавленные</h2>
    <div class="drama-grid">
        <?php foreach ($recentlyAdded as $drama): ?>
            <div class="drama-card">
                <div class="drama-poster" style="background-image: url('<?= htmlspecialchars($drama['poster'] ?? '/images/default-poster.jpg') ?>');"></div>
                <div class="drama-info">
                    <div class="drama-title"><?= htmlspecialchars($drama['title']) ?></div>
                    <div>Статус: <?= $drama['status'] ?></div>
                    <?php if ($drama['rating']): ?>
                        <div>Оценка: ★ <?= $drama['rating'] ?></div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>