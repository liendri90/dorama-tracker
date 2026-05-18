// views/errors/debug.php
<!DOCTYPE html>
<html>
<head>
    <title>Ошибка <?= $errorCode ?></title>
    <style>
        body {
            font-family: monospace;
            background: #1e1e1e;
            color: #d4d4d4;
            padding: 20px;
        }
        .error-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .error-header {
            background: #2d2d2d;
            border-left: 4px solid #f48771;
            padding: 20px;
            margin-bottom: 20px;
        }
        .error-message {
            color: #f48771;
            font-size: 18px;
            margin-bottom: 10px;
        }
        .error-file {
            color: #9cdcfe;
            font-size: 14px;
        }
        .trace-item {
            background: #2d2d2d;
            padding: 10px;
            margin-bottom: 5px;
            font-size: 13px;
        }
        .trace-file {
            color: #ce9178;
        }
        .trace-line {
            color: #b5cea8;
        }
        pre {
            background: #252526;
            padding: 15px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
<div class="error-container">
    <div class="error-header">
        <div class="error-message">
            <?= htmlspecialchars($exception->getMessage()) ?>
        </div>
        <div class="error-file">
             <?= htmlspecialchars($exception->getFile()) ?> : <?= $exception->getLine() ?>
        </div>
    </div>

    <h3>Stack Trace:</h3>
    <?php foreach ($exception->getTrace() as $i => $trace): ?>
        <div class="trace-item">
            <strong>#<?= $i ?></strong>
            <span class="trace-file"><?= htmlspecialchars($trace['file'] ?? '[internal]') ?></span>
            :<span class="trace-line"><?= $trace['line'] ?? '0' ?></span>
            <div style="margin-left: 30px; color: #dcdcaa;">
                <?= htmlspecialchars($trace['function'] ?? '') ?>()
            </div>
        </div>
    <?php endforeach; ?>

    <h3>GET Parameters:</h3>
    <pre><?= htmlspecialchars(print_r($_GET, true)) ?></pre>

    <h3>POST Parameters:</h3>
    <pre><?= htmlspecialchars(print_r($_POST, true)) ?></pre>

    <h3>Session Data:</h3>
    <pre><?= htmlspecialchars(print_r($_SESSION ?? [], true)) ?></pre></div>
</body>
</html>