<div>
    <?php if (isset($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div style="display: flex; gap: 30px;">
        <div style="flex: 0 0 200px; text-align: center;">
            <div style="width: 150px; height: 150px; border-radius: 50%; background-size: cover; background-position: center; background-image: url('<?= htmlspecialchars($profileUser['avatar'] ?? '/images/default-avatar.png') ?>'); margin: 0 auto;"></div>

            <?php if ($isOwner): ?>
                <form method="POST" action="/profile/avatar" enctype="multipart/form-data" style="margin-top: 15px;">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                    <input type="file" name="avatar" accept="image/*" required style="margin-bottom: 10px;">
                    <button type="submit" class="btn">Загрузить аватар</button>
                </form>
            <?php endif; ?>
        </div>

        <div style="flex: 1;">
            <h1><?= htmlspecialchars($profileUser['username']) ?></h1>

            <?php if ($isOwner): ?>
                <form method="POST" action="/profile" style="margin-top: 20px;">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                    <input type="hidden" name="_method" value="PUT">
                    <div style="margin-bottom: 15px;">
                        <label>Имя пользователя:</label>
                        <input type="text" name="username" value="<?= htmlspecialchars($profileUser['username']) ?>" required style="margin-left: 10px; padding: 5px;">
                        <button type="submit" class="btn">Обновить</button>
                    </div>
                </form>
            <?php endif; ?>

            <p><strong>Email:</strong> <?= htmlspecialchars($profileUser['email']) ?></p>
            <p><strong>Роль:</strong> <?= \DoramaTracker\Enums\UserRole::tryFrom($profileUser['role'] ?? '')?->label() ?? 'Пользователь' ?></p>
            <p><strong>Зарегистрирован:</strong> <?= date('d.m.Y', strtotime($profileUser['registered_at'])) ?></p>
        </div>
    </div>

    <div style="margin-top: 40px;">
        <h2>Статистика</h2>
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-top: 20px;">
            <div style="background: white; padding: 15px; text-align: center; border-radius: 10px;">
                <h3>Просмотрено</h3>
                <p style="font-size: 24px; font-weight: bold;"><?= $stats['total_watched'] ?></p>
            </div>
            <div style="background: white; padding: 15px; text-align: center; border-radius: 10px;">
                <h3>В процессе</h3>
                <p style="font-size: 24px; font-weight: bold;"><?= $stats['in_progress'] ?></p>
            </div>
            <div style="background: white; padding: 15px; text-align: center; border-radius: 10px;">
                <h3>В планах</h3>
                <p style="font-size: 24px; font-weight: bold;"><?= $stats['planning'] ?></p>
            </div>
            <div style="background: white; padding: 15px; text-align: center; border-radius: 10px;">
                <h3>Средний рейтинг</h3>
                <p style="font-size: 24px; font-weight: bold;"><?= $stats['average_rating'] ?></p>
            </div>
        </div>

        <?php if (!empty($stats['countries_stats'])): ?>
            <div style="margin-top: 30px; background: white; padding: 20px; border-radius: 10px;">
                <h3>Просмотрено по странам</h3>
                <?php foreach ($stats['countries_stats'] as $country): ?>
                    <div style="margin: 10px 0;">
                        <strong><?= htmlspecialchars($country['country']) ?>:</strong> <?= $country['count'] ?> дорам
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>