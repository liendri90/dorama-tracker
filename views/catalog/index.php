<?php
use DoramaTracker\Helpers\FlagHelper;
?>

<div>
    <h1>Каталог дорам</h1>

    <form method="GET" action="/catalog" class="search-form">
        <input type="text" name="search" placeholder="Поиск дорам..." value="<?= htmlspecialchars($search ?? '') ?>">
        <select name="country">
            <option value="">Все страны</option>
            <?php foreach ($countries as $c): ?>
                <option value="<?= $c['code'] ?>" <?= ($selectedCountry ?? '') === $c['code'] ? 'selected' : '' ?>>
                    <?= FlagHelper::getFlag($c['code']) ?> <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Поиск</button>
    </form>

    <?php if (isset($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="drama-grid">
        <?php foreach ($dramas as $drama): ?>
            <div class="drama-card">
                <div class="drama-poster" style="background-image: url('<?= htmlspecialchars($drama['poster_url'] ?? '/images/default-poster.jpg') ?>');"></div>
                <div class="drama-info">
                    <div class="drama-title"><?= htmlspecialchars($drama['title']) ?></div>
                    <div class="drama-country">
                        <?= FlagHelper::getFlag($drama['country_flag']) ?> <?= htmlspecialchars($drama['country']) ?> • <?= $drama['year'] ?>
                    </div>
                    <div class="drama-rating">★ <?= number_format($drama['avg_rating'] ?? 0, 1) ?></div>
                    <a href="/catalog/<?= $drama['id'] ?>" class="btn" style="margin-top: 10px;">Подробнее</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Пагинация -->
    <?php if (($pagination['last_page'] ?? 1) > 1): ?>
        <div style="display: flex; justify-content: center; gap: 10px; margin-top: 30px;">
            <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
                <a href="?page=<?= $i ?>&search=<?= urlencode($search ?? '') ?>&country=<?= urlencode($selectedCountry ?? '') ?>"
                   class="btn"
                   style="background: <?= ($pagination['current_page'] ?? 1) == $i ? '#3498db' : '#95a5a6' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>