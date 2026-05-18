@echo off
chcp 65001 > nul
echo DoramaTracker - Миграция на PHP 8.5

if not exist "migration_reports" mkdir migration_reports

echo.
echo [1/4] Анализ кода до миграции...
php vendor/bin/phpcs --standard=phpcs.xml src/ > migration_reports/1_phpcs_before.txt 2>&1
echo Готово

echo.
echo [2/4] Предпросмотр изменений Rector...
php vendor/bin/rector process src/ --dry-run --config=rector.php > migration_reports/2_rector_preview.txt 2>&1
echo Готово

echo.
echo [3/4] Применение изменений Rector...
php vendor/bin/rector process src/ --config=rector.php > migration_reports/3_rector_applied.txt 2>&1
echo Готово

echo.
echo [4/4] Анализ кода после миграции...
php vendor/bin/phpcs --standard=phpcs.xml src/ > migration_reports/4_phpcs_after.txt 2>&1
echo Готово

echo Миграция завершена!
echo Отчеты сохранены в папке migration_reports
pause