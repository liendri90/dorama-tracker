<div style="max-width: 400px; margin: 50px auto;">
    <h1>Регистрация</h1>

    <?php if (isset($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/register">
        <div style="margin-bottom: 15px;">
            <label>Имя пользователя:</label>
            <input type="text" name="username" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label>Email:</label>
            <input type="email" name="email" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label>Пароль:</label>
            <input type="password" name="password" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>
        <button type="submit" class="btn">Зарегистрироваться</button>
    </form>

    <p style="margin-top: 20px;">
        Уже есть аккаунт? <a href="/login">Войти</a>
    </p>
</div>