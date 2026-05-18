<?php
use DoramaTracker\Helpers\FlagHelper;
?>

<div style="max-width: 600px; margin: 0 auto;">
    <h1>Редактирование дорамы</h1>

    <div style="background: white; padding: 20px; border-radius: 10px;">
        <form method="POST" action="/admin/dramas/edit/<?= $drama['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
            <input type="hidden" name="_method" value="PUT">

            <div style="margin-bottom: 15px;">
                <label>Название *</label>
                <input type="text" name="title" value="<?= htmlspecialchars($drama['title']) ?>" required style="width: 100%; padding: 8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label>Страна *</label>
                <select name="country" required style="width: 100%; padding: 8px;">
                    <option value="Корея" <?= $drama['country'] == 'Корея' ? 'selected' : '' ?>>🇰🇷 Корея</option>
                    <option value="Таиланд" <?= $drama['country'] == 'Таиланд' ? 'selected' : '' ?>>🇹🇭 Таиланд</option>
                    <option value="Япония" <?= $drama['country'] == 'Япония' ? 'selected' : '' ?>>🇯🇵 Япония</option>
                    <option value="Китай" <?= $drama['country'] == 'Китай' ? 'selected' : '' ?>>🇨🇳 Китай</option>
                    <option value="Тайвань" <?= $drama['country'] == 'Тайвань' ? 'selected' : '' ?>>🇹🇼 Тайвань</option>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label>Код страны (для флага) *</label>
                <input type="text" name="country_flag" value="<?= htmlspecialchars($drama['country_flag']) ?>" required style="width: 100%; padding: 8px;">
                <small style="color: #666; display: block; margin-top: 5px;">
                    Доступные коды: kr, th, jp, cn, tw
                </small>
            </div>

            <div style="margin-bottom: 15px;">
                <label>Год</label>
                <input type="number" name="year" value="<?= $drama['year'] ?>" style="width: 100%; padding: 8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label>Количество эпизодов</label>
                <input type="number" name="episodes" value="<?= $drama['episodes'] ?>" style="width: 100%; padding: 8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label>Описание</label>
                <textarea name="description" rows="5" style="width: 100%; padding: 8px;"><?= htmlspecialchars($drama['description'] ?? '') ?></textarea>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn">Сохранить</button>
                <a href="/admin/dramas" class="btn" style="background: #95a5a6;">Отмена</a>
            </div>
        </form>
    </div>
</div>