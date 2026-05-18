<div style="padding: 20px;">
    <h1>Админ-панель</h1>

    <?php if (isset($error)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px;">
        <div style="background: #007bff; color: white; padding: 20px; border-radius: 8px;">
            <h3>Пользователи</h3>
            <p style="font-size: 32px; margin: 10px 0;"><?= $totalUsers ?? 0 ?></p>
        </div>

        <div style="background: #28a745; color: white; padding: 20px; border-radius: 8px;">
            <h3>Дорамы</h3>
            <p style="font-size: 32px; margin: 10px 0;"><?= $totalDramas ?? 0 ?></p>
        </div>

        <div style="background: #ffc107; color: #333; padding: 20px; border-radius: 8px;">
            <h3>Отзывы</h3>
            <p style="font-size: 32px; margin: 10px 0;"><?= $totalReviews ?? 0 ?></p>
        </div>
    </div>

    <div style="margin-top: 40px;">
        <h2>Управление</h2>
        <ul style="list-style: none; padding: 0;">
            <li style="margin: 10px 0;">
                <a href="/admin/dramas" style="color: #007bff; text-decoration: none;"> Управление дорамами</a>
            </li>
            <li style="margin: 10px 0;">
                <a href="/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: #dc3545; text-decoration: none;"> Выйти</a>
            </li>
        </ul>
        <form id="logout-form" action="/logout" method="POST" style="display: none;">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
        </form>
    </div>
</div>