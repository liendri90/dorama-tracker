<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DoramaTracker - Трекер дорам</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            background: #f5f5f5;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: #2c3e50;
            color: white;
            padding: 15px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo a {
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            padding: 5px 10px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .nav a:hover {
            background: #34495e;
        }

        .nav form {
            display: inline;
        }

        .nav button {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            margin-left: 20px;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 16px;
        }

        .nav button:hover {
            background: #34495e;
        }

        .main {
            min-height: calc(100vh - 160px);
        }

        .footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 40px;
        }

        .flash-message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .flash-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .flash-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .drama-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .drama-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .drama-card:hover {
            transform: translateY(-5px);
        }

        .drama-poster {
            height: 300px;
            background-size: cover;
            background-position: center;
            background-color: #ddd;
        }

        .drama-info {
            padding: 15px;
        }

        .drama-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .drama-country {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .drama-rating {
            color: #f39c12;
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            padding: 8px 15px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            background: #2980b9;
        }

        .btn-danger {
            background: #e74c3c;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .search-form {
            margin-bottom: 20px;
        }

        .search-form input, .search-form select {
            padding: 8px;
            margin-right: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="header">
    <div class="container">
        <div class="logo">
            <a href="/">DoramaTracker</a>
        </div>
        <div class="nav">
            <a href="/catalog">Каталог</a>
            <?php if ($currentUser): ?>
                <a href="/dashboard">Главная</a>
                <a href="/my-list">Мой список</a>
                <a href="/friends">Друзья</a>
                <a href="/profile/<?= htmlspecialchars($currentUser['username']) ?>">Профиль</a>
                <?php if (($currentUser['role'] ?? '') === \DoramaTracker\Enums\UserRole::ADMIN->value): ?>
                    <a href="/admin">Админ-панель</a>
                <?php endif; ?>
                <form method="POST" action="/logout">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                    <button type="submit">Выйти</button>
                </form>
            <?php else: ?>
                <a href="/login">Вход</a>
                <a href="/register">Регистрация</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="main">
    <div class="container">
        <?php if (isset($_SESSION['flash_success'])): ?>
            <div class="flash-message flash-success">
                <?= htmlspecialchars($_SESSION['flash_success']) ?>
                <?php unset($_SESSION['flash_success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['flash_error'])): ?>
            <div class="flash-message flash-error">
                <?= htmlspecialchars($_SESSION['flash_error']) ?>
                <?php unset($_SESSION['flash_error']); ?>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </div>
</div>

<div class="footer">
    <div class="container">
        <p>&copy; 2026 DoramaTracker. Все права защищены.</p>
    </div>
</div>
</body>
</html>