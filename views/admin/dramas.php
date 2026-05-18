<?php
use DoramaTracker\Helpers\FlagHelper;

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<div style="padding: 20px; max-width: 1400px; margin: 0 auto;">
    <div style="margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <a href="/admin" style="color: #007bff; text-decoration: none;"> Админ-панель</a>
            <span style="color: #6c757d;">/</span>
            <span style="color: #333; font-weight: bold;"> Управление дорамами</span>
        </div>
        <a href="/admin" style="display: inline-flex; align-items: center; gap: 5px; background: #6c757d; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; transition: background 0.3s;">
            ← Назад в админ-панель
        </a>
    </div>

    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; border-radius: 12px; margin-bottom: 30px;">
        <h1 style="margin: 0 0 10px 0; font-size: 28px;"> Управление дорамами</h1>
        <p style="margin: 0; opacity: 0.9;">Добавление, редактирование и удаление дорам</p>
    </div>

    <?php if (isset($_SESSION['flash_success'])): ?>
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #28a745;">
            <?= htmlspecialchars($_SESSION['flash_success']) ?>
            <?php unset($_SESSION['flash_success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['flash_error'])): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #dc3545;">
            <?= htmlspecialchars($_SESSION['flash_error']) ?>
            <?php unset($_SESSION['flash_error']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #dc3545;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div style="background: white; padding: 25px; border-radius: 12px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <h2 style="margin-top: 0; margin-bottom: 20px; color: #333;"> Добавить новую дораму</h2>
        <form method="POST" action="/admin/dramas/add" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Название <span style="color: #dc3545;">*</span></label>
                <input type="text" name="title" required style="width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 14px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Страна <span style="color: #dc3545;">*</span></label>
                <select name="country" required style="width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 6px;">
                    <option value="Корея">🇰🇷 Корея</option>
                    <option value="Таиланд">🇹🇭 Таиланд</option>
                    <option value="Япония">🇯🇵 Япония</option>
                    <option value="Китай">🇨🇳 Китай</option>
                    <option value="Тайвань">🇹🇼 Тайвань</option>
                </select>
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Код страны <span style="color: #dc3545;">*</span></label>
                <input type="text" name="country_flag" placeholder="kr, th, jp, cn, tw" required style="width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 6px;">
                <small style="color: #666;">Доступные коды: kr, th, jp, cn, tw</small>
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Год</label>
                <input type="number" name="year" style="width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 6px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Количество эпизодов</label>
                <input type="number" name="episodes" value="0" style="width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 6px;">
            </div>

            <div style="grid-column: span 2;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Описание</label>
                <textarea name="description" rows="3" style="width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 6px;"></textarea>
            </div>

            <div style="grid-column: span 2;">
                <button type="submit" style="background: #28a745; color: white; padding: 12px 25px; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold;">
                     Добавить дораму
                </button>
            </div>
        </form>
    </div>

    <div style="background: white; padding: 20px; border-radius: 12px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <form method="GET" action="/admin/dramas" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <input type="text" name="search" placeholder=" Поиск дорам..." value="<?= htmlspecialchars($search ?? '') ?>" style="flex: 1; padding: 10px; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 14px;">
            <button type="submit" style="background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer;">Найти</button>
            <?php if (!empty($search)): ?>
                <a href="/admin/dramas" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px;">Сбросить</a>
            <?php endif; ?>
        </form>
    </div>

    <div style="background: white; border-radius: 12px; overflow-x: auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
            <tr style="background: #2c3e50; color: white;">
                <th style="padding: 15px; text-align: left;">ID</th>
                <th style="padding: 15px; text-align: center;">Флаг</th>
                <th style="padding: 15px; text-align: left;">Название</th>
                <th style="padding: 15px; text-align: left;">Страна</th>
                <th style="padding: 15px; text-align: center;">Год</th>
                <th style="padding: 15px; text-align: center;">Эпизоды</th>
                <th style="padding: 15px; text-align: center;">Постер</th>
                <th style="padding: 15px; text-align: center;">Действия</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($dramas)): ?>
                <tr>
                    <td colspan="8" style="padding: 40px; text-align: center; color: #666;">
                         Дорамы не найдены
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($dramas as $drama): ?>
                    <?php
                    $dramaId = is_array($drama) ? ($drama['id'] ?? 0) : ($drama->id ?? 0);
                    $dramaTitle = is_array($drama) ? ($drama['title'] ?? '') : ($drama->title ?? '');
                    $dramaCountry = is_array($drama) ? ($drama['country'] ?? '') : ($drama->country ?? '');
                    $dramaCountryFlag = is_array($drama) ? ($drama['country_flag'] ?? '') : ($drama->country_flag ?? '');
                    $dramaYear = is_array($drama) ? ($drama['year'] ?? '') : ($drama->year ?? '');
                    $dramaEpisodes = is_array($drama) ? ($drama['episodes'] ?? 0) : ($drama->episodes ?? 0);
                    $dramaPoster = is_array($drama) ? ($drama['poster'] ?? null) : ($drama->poster ?? null);
                    ?>
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td style="padding: 12px;"><?= $dramaId ?></td>
                        <td style="padding: 12px; text-align: center;">
                            <?php if ($dramaCountryFlag): ?>
                                <?= FlagHelper::getFlag($dramaCountryFlag) ?>
                            <?php else: ?>
                                🏳️
                            <?php endif; ?>
                        </td>
                        <td style="padding: 12px;">
                            <a href="/catalog/<?= $dramaId ?>" style="color: #007bff; text-decoration: none; font-weight: 500;">
                                <?= htmlspecialchars($dramaTitle) ?>
                            </a>
                        </td>
                        <td style="padding: 12px;"><?= htmlspecialchars($dramaCountry) ?></td>
                        <td style="padding: 12px; text-align: center;"><?= $dramaYear ?: '-' ?></td>
                        <td style="padding: 12px; text-align: center;"><?= $dramaEpisodes ?></td>
                        <td style="padding: 12px; text-align: center;">
                            <?php if ($dramaPoster): ?>
                                <img src="<?= htmlspecialchars($dramaPoster) ?>" style="height: 50px; width: auto; border-radius: 4px;">
                            <?php else: ?>
                                <form method="POST" action="/admin/dramas/<?= $dramaId ?>/poster" enctype="multipart/form-data" style="display: inline-block;">
                                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                    <input type="file" name="poster" accept="image/jpeg,image/png,image/webp" required style="display: inline-block; width: auto; font-size: 11px;">
                                    <button type="submit" style="background: #17a2b8; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; font-size: 11px;">Загрузить</button>
                                </form>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 12px; text-align: center; white-space: nowrap;">
                            <a href="/admin/dramas/edit/<?= $dramaId ?>" style="background: #f39c12; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; margin-right: 5px; display: inline-block; font-size: 12px;">
                                 Редактировать
                            </a>
                            <form method="POST" action="/admin/dramas/delete/<?= $dramaId ?>" style="display: inline-block;" onsubmit="return confirm('Вы уверены, что хотите удалить дораму «<?= htmlspecialchars($dramaTitle) ?>»? Это действие необратимо.')">
                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" style="background: #dc3545; color: white; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px;">
                                     Удалить
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (isset($pagination) && ($pagination['last_page'] ?? 1) > 1): ?>
        <div style="display: flex; justify-content: center; gap: 8px; margin-top: 30px; flex-wrap: wrap;">
            <?php if (($pagination['current_page'] ?? 1) > 1): ?>
                <a href="?page=<?= ($pagination['current_page'] ?? 1) - 1 ?>&search=<?= urlencode($search ?? '') ?>"
                   style="background: #6c757d; color: white; padding: 8px 15px; text-decoration: none; border-radius: 6px;">
                    ← Назад
                </a>
            <?php endif; ?>

            <?php
            $currentPage = $pagination['current_page'] ?? 1;
            $lastPage = $pagination['last_page'] ?? 1;
            $startPage = max(1, $currentPage - 2);
            $endPage = min($lastPage, $currentPage + 2);

            for ($i = $startPage; $i <= $endPage; $i++): ?>
                <a href="?page=<?= $i ?>&search=<?= urlencode($search ?? '') ?>"
                   style="background: <?= $currentPage == $i ? '#007bff' : '#6c757d' ?>; color: white; padding: 8px 15px; text-decoration: none; border-radius: 6px;">
                    <?= $i ?>
                </a>
            <?php endfor; ?>

            <?php if ($currentPage < $lastPage): ?>
                <a href="?page=<?= $currentPage + 1 ?>&search=<?= urlencode($search ?? '') ?>"
                   style="background: #6c757d; color: white; padding: 8px 15px; text-decoration: none; border-radius: 6px;">
                    Вперед →
                </a>
            <?php endif; ?>
        </div>

        <div style="text-align: center; margin-top: 15px; color: #666;">
            Страница <?= $currentPage ?> из <?= $lastPage ?> | Всего: <?= $pagination['total'] ?? 0 ?> дорам
        </div>
    <?php endif; ?>
</div>

<style>
    .btn:hover {
        opacity: 0.85;
        transition: opacity 0.3s;
    }

    table tr:hover {
        background: #f8f9fa;
    }

    input:focus, select:focus, textarea:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0,123,255,0.3);
    }
</style>