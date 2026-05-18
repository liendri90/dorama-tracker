<div>
    <h1>Друзья</h1>

    <div style="background: white; padding: 20px; border-radius: 10px; margin-bottom: 30px;">
        <h2>Найти друзей</h2>
        <div style="display: flex; gap: 10px;">
            <input type="text" id="friend-search" placeholder="Введите имя пользователя..." style="flex: 1; padding: 10px;">
            <button id="search-btn" class="btn">Поиск</button>
        </div>
        <div id="search-results" style="margin-top: 15px;"></div>
    </div>

    <?php if (!empty($pendingRequests)): ?>
        <div style="background: white; padding: 20px; border-radius: 10px; margin-bottom: 30px;">
            <h2>Заявки в друзья</h2>
            <?php foreach ($pendingRequests as $request): ?>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px; border-bottom: 1px solid #eee;">
                    <div>
                        <strong><?= htmlspecialchars($request->username ?? '') ?></strong>
                        <small>хочет добавить вас в друзья</small>
                    </div>
                    <div>
                        <form method="POST" action="/friends/accept/<?= $request->id ?>" style="display: inline;">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                            <button type="submit" class="btn" style="background: #27ae60;">Принять</button>
                        </form>
                        <form method="POST" action="/friends/reject/<?= $request->id ?>" style="display: inline;">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                            <button type="submit" class="btn btn-danger">Отклонить</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div style="background: white; padding: 20px; border-radius: 10px;">
        <h2>Мои друзья (<?= count($friends) ?>)</h2>
        <?php if (empty($friends)): ?>
            <p>У вас пока нет друзей. Найдите их с помощью поиска выше!</p>
        <?php else: ?>
            <div style="display: grid; gap: 15px;">
                <?php foreach ($friends as $friend): ?>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px; border-bottom: 1px solid #eee;">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="width: 50px; height: 50px; border-radius: 50%; background-size: cover; background-position: center; background-image: url('<?= htmlspecialchars($friend['avatar'] ?? '/images/default-avatar.png') ?>');"></div>
                            <div>
                                <strong><?= htmlspecialchars($friend['username']) ?></strong>
                                <div><small>Просмотрено дорам: <?= $friend['total_watched'] ?? 0 ?></small></div>
                            </div>
                        </div>
                        <form method="POST" action="/friends/<?= $friend['id'] ?>" onsubmit="return confirm('Удалить друга из списка?')">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-danger">Удалить</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.getElementById('search-btn').addEventListener('click', async function() {
        const query = document.getElementById('friend-search').value;
        if (query.length < 2) {
            alert('Введите минимум 2 символа');
            return;
        }

        const response = await fetch(`/friends/search?q=${encodeURIComponent(query)}`);
        const data = await response.json();

        const resultsDiv = document.getElementById('search-results');
        if (data.users && data.users.length > 0) {
            resultsDiv.innerHTML = '<h3>Результаты поиска:</h3>' + data.users.map(user => `
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px; border: 1px solid #ddd; margin-bottom: 5px; border-radius: 5px;">
                <div>
                    <strong>${escapeHtml(user.username)}</strong>
                </div>
                <form method="POST" action="/friends/request/${user.id}">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                    <button type="submit" class="btn">Добавить в друзья</button>
                </form>
            </div>
        `).join('');
        } else {
            resultsDiv.innerHTML = '<p>Пользователи не найдены</p>';
        }
    });

    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }
</script>