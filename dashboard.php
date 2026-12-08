<?php
require_once __DIR__ . '/app/bootstrap.php';
require_login();

$user = $userModel->find((int) $_SESSION['user_id']);
if ($user === null) {
    $_SESSION = [];
    session_destroy();
    flash('Учётная запись не найдена. Войдите снова.', 'error');
    redirect('/login.php');
}
$bookings = $bookingModel->forUser((int) $user['id']);
$confirmedCount = count(array_filter($bookings, static fn(array $booking): bool => $booking['status'] === 'confirmed'));
$pageTitle = 'Личный кабинет — Eventora';
require __DIR__ . '/views/layouts/header.php';
?>

<section>
    <span class="eyebrow">Личный кабинет</span>
    <h1>Привет, <?= e($user['name']) ?>!</h1>
    <p class="muted">Управляй билетами и возвращайся к планам на хорошие события.</p>

    <div class="stats-grid">
        <div class="stat-card"><strong><?= $confirmedCount ?></strong><span>Активных бронирований</span></div>
        <div class="stat-card"><strong><?= e(ucfirst((string) $user['role'])) ?></strong><span>Роль аккаунта</span></div>
        <div class="stat-card"><strong><?= e(date('d.m.Y', strtotime((string) $user['created_at']))) ?></strong><span>С Eventora с</span></div>
    </div>

    <div class="button-row">
        <a class="button" href="/index.php">Найти мероприятие</a>
        <a class="button button-secondary" href="/bookings.php">Мои бронирования</a>
        <?php if ($user['role'] === 'admin'): ?><a class="button button-secondary" href="/views/admin/index.php">Панель администратора</a><?php endif; ?>
    </div>

    <div class="section-heading"><div><h2>Недавние бронирования</h2></div></div>
    <?php if ($bookings !== []): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Мероприятие</th><th>Дата события</th><th>Билеты</th><th>Статус</th></tr></thead>
                <tbody>
                <?php foreach (array_slice($bookings, 0, 5) as $booking): ?>
                    <tr>
                        <td><a href="/event_details.php?id=<?= (int) $booking['event_id'] ?>"><?= e($booking['title']) ?></a></td>
                        <td><?= e(format_event_date((string) $booking['event_date'])) ?></td>
                        <td><?= (int) $booking['quantity'] ?></td>
                        <td><?= $booking['status'] === 'confirmed' ? 'Подтверждено' : 'Отменено' ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state"><p>Бронирований пока нет. Найди первое событие, которое захочется посетить.</p><a class="button" href="/index.php">Смотреть события</a></div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
