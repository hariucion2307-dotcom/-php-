<?php
require_once __DIR__ . '/app/bootstrap.php';
$eventId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if ($eventId === false || $eventId === null || $eventId < 1) {
    redirect('/index.php');
}
$event = $eventModel->find($eventId);
if ($event === null) {
    http_response_code(404);
    $pageTitle = 'Мероприятие не найдено — Eventora';
    require __DIR__ . '/views/layouts/header.php';
    ?>
    <div class="empty-state"><h1>Мероприятие не найдено</h1><p>Возможно, оно было удалено или ссылка устарела.</p><a class="button" href="/index.php">Все мероприятия</a></div>
    <?php
    require __DIR__ . '/views/layouts/footer.php';
    exit;
}

$pageTitle = $event['title'] . ' — Eventora';
$icons = ['Музыка' => '♫', 'Образование' => '✎', 'Искусство' => '◈', 'Спорт' => '↗', 'Технологии' => '⌘'];
require __DIR__ . '/views/layouts/header.php';
?>
<p><a href="/index.php">← Все мероприятия</a></p>
<div class="detail-layout">
    <article class="detail-card">
        <div class="detail-art" data-category="<?= e($event['category']) ?>" aria-hidden="true"><span class="detail-icon"><?= e($icons[$event['category']] ?? '✦') ?></span></div>
        <span class="pill"><?= e($event['category']) ?></span>
        <h1><?= e($event['title']) ?></h1>
        <p class="muted"><?= nl2br(e($event['description'])) ?></p>
        <?php if ($event['accessible']): ?><p>♿ На площадке предусмотрена доступная среда.</p><?php endif; ?>
    </article>
    <aside class="detail-card detail-sidebar">
        <h2>Детали события</h2>
        <div class="info-row"><span>Дата и время</span><strong><?= e(format_event_date((string) $event['event_date'])) ?></strong></div>
        <div class="info-row"><span>Место</span><strong><?= e($event['location']) ?></strong></div>
        <div class="info-row"><span>Билет</span><strong><?= e(number_format((float) $event['price'], 2)) ?> MDL</strong></div>
        <div class="info-row"><span>Доступно</span><strong><?= (int) $event['available_tickets'] ?></strong></div>
        <?php if ((int) $event['available_tickets'] > 0 && strtotime((string) $event['event_date']) > time()): ?>
            <?php if (isset($_SESSION['user_id'])): ?>
                <form action="/bookings.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="event_id" value="<?= (int) $event['id'] ?>">
                    <div class="field">
                        <label for="quantity">Количество билетов (1–20)</label>
                        <input id="quantity" name="quantity" type="number" min="1" max="20" value="1" required>
                    </div>
                    <button class="button" type="submit">Забронировать</button>
                </form>
            <?php else: ?>
                <p class="muted">Чтобы забронировать билет, войдите в аккаунт.</p>
                <a class="button" href="/login.php">Войти и забронировать</a>
            <?php endif; ?>
        <?php else: ?>
            <p class="muted">Билетов нет или мероприятие уже прошло.</p>
        <?php endif; ?>
    </aside>
</div>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
