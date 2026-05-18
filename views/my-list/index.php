<?php
use DoramaTracker\Helpers\FlagHelper;
?>

<div>
    <h1>Мой список дорам</h1>

    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 30px;">
        <div style="background: white; padding: 15px; text-align: center; border-radius: 10px;">
            <h3>Всего</h3>
            <p style="font-size: 24px; font-weight: bold;"><?= $stats['total'] ?></p>
        </div>
        <div style="background: white; padding: 15px; text-align: center; border-radius: 10px;">
            <h3>Просмотрено</h3>
            <p style="font-size: 24px; font-weight: bold;"><?= $stats['watched'] ?></p>
        </div>
        <div style="background: white; padding: 15px; text-align: center; border-radius: 10px;">
            <h3>В процессе</h3>
            <p style="font-size: 24px; font-weight: bold;"><?= $stats['in_progress'] ?></p>
        </div>
        <div style="background: white; padding: 15px; text-align: center; border-radius: 10px;">
            <h3>В планах</h3>
            <p style="font-size: 24px; font-weight: bold;"><?= $stats['planning'] ?></p>
        </div>
    </div>

    <?php if (empty($items)): ?>
        <p>Ваш список пуст. <a href="/catalog">Добавьте дорамы</a></p>
    <?php else: ?>
        <div class="drama-grid">
            <?php foreach ($items as $item): ?>
                <div class="drama-card">
                    <div class="drama-poster" style="background-image: url('<?= htmlspecialchars($item['poster_url'] ?? '/images/default-poster.jpg') ?>');"></div>
                    <div class="drama-info">
                        <div class="drama-title"><?= htmlspecialchars($item['title']) ?></div>
                        <div class="drama-country">
                            <?= FlagHelper::getFlag($item['country_flag']) ?> <?= htmlspecialchars($item['country'] ?? '') ?>
                            <?php if (!empty($item['year'])): ?>• <?= $item['year'] ?><?php endif; ?>
                        </div>

                        <form method="POST" action="/my-list/<?= $item['id'] ?>/status" style="margin: 10px 0;">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                            <input type="hidden" name="_method" value="PUT">
                            <select name="status" onchange="this.form.submit()" style="width: 100%; padding: 5px;">
                                <?php foreach ($statuses as $status): ?>
                                    <option value="<?= $status ?>" <?= $item['status'] === $status ? 'selected' : '' ?>>
                                        <?= $status ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </form>

                        <form method="POST" action="/my-list/<?= $item['id'] ?>/rating" style="margin: 10px 0;">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                            <input type="hidden" name="_method" value="PUT">
                            <select name="rating" onchange="this.form.submit()" style="width: 100%; padding: 5px;">
                                <option value="">Оценка</option>
                                <?php for ($i = 1; $i <= 10; $i++): ?>
                                    <option value="<?= $i ?>" <?= ($item['rating'] ?? '') == $i ? 'selected' : '' ?>>
                                        <?= $i ?> / 10
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </form>

                        <form method="POST" action="/my-list/<?= $item['id'] ?>/review" style="margin: 10px 0;">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                            <textarea name="review" placeholder="Ваша рецензия..." rows="2" style="width: 100%; padding: 5px;"><?= htmlspecialchars($item['review'] ?? '') ?></textarea>
                            <button type="submit" class="btn" style="margin-top: 5px;">Сохранить</button>
                        </form>

                        <form method="POST" action="/my-list/<?= $item['id'] ?>" onsubmit="return confirm('Удалить дораму из списка?')">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-danger">Удалить</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>