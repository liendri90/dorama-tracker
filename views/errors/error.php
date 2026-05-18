<div style="text-align: center; padding: 50px;">
    <h1>Error <?= $errorCode ?? 500 ?></h1>
    <p><?= htmlspecialchars($errorMessage ?? 'An error occurred') ?></p>
    <a href="/" class="btn">Go Home</a>
</div>