<div>
    <h1>Каталог дорам</h1>

    <form method="GET" action="/catalog" class="search-form">
        <input type="text" name="search" placeholder="Поиск дорам..." value="<?= htmlspecialchars($search ?? '') ?>">
        <select name="country">
            <option value="">Все страны</option>
            <?php foreach ($countries as $c): ?>  <!-- Было $Countries, исправлено на $countries -->
                <option value="<?= $c['code'] ?>" <?= ($selectedCountry ?? '') === $c['code'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Поиск</button>
    </form>

    <?php if (isset($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="drama-grid">
        <?php foreach ($dramas as $drama): ?>  <!-- Было $Sdramas, исправлено на $dramas -->
            <div class="drama-card">
                <div class="drama-poster" style="background-image: url('<?= htmlspecialchars($drama['poster_url']) ?>');"></div>
                <div class="drama-info">
                    <div class="drama-title"><?= htmlspecialchars($drama['title']) ?></div>
                    <div class="drama-country"><?= htmlspecialchars($drama['country']) ?> • <?= $drama['year'] ?></div>
                    <div class="drama-rating">★ <?= $drama['avg_rating'] ?></div>
                    <a href="/catalog/<?= $drama['id'] ?>" class="btn" style="margin-top: 10px;">Подробнее</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>