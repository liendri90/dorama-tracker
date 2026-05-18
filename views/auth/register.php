<?php
// Генерируем CSRF токен если его нет
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<div style="max-width: 500px; margin: 50px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <h1 style="text-align: center; margin-bottom: 30px; color: #333;">Регистрация</h1>

    <?php if (isset($error)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/register">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Имя пользователя:</label>
            <input type="text" name="username" required
                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;"
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            <?php if (isset($errors['username'])): ?>
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;"><?= htmlspecialchars($errors['username']) ?></div>
            <?php endif; ?>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Email:</label>
            <input type="email" name="email" required
                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            <?php if (isset($errors['email'])): ?>
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;"><?= htmlspecialchars($errors['email']) ?></div>
            <?php endif; ?>
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Пароль:</label>
            <input type="password" name="password" required
                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;">
            <div style="color: #666; font-size: 12px; margin-top: 5px;">Минимум 6 символов</div>
            <?php if (isset($errors['password'])): ?>
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;"><?= htmlspecialchars($errors['password']) ?></div>
            <?php endif; ?>
        </div>

        <button type="submit" style="width: 100%; padding: 12px; background: #28a745; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; font-weight: bold;">
            Зарегистрироваться
        </button>
    </form>

    <p style="margin-top: 20px; text-align: center; color: #666;">
        Уже есть аккаунт? <a href="/login" style="color: #007bff; text-decoration: none;">Войти</a>
    </p>
</div>

<style>
    button:hover {
        opacity: 0.9;
    }
    input:focus {
        outline: none;
        border-color: #28a745;
        box-shadow: 0 0 5px rgba(40,167,69,0.3);
    }
</style>