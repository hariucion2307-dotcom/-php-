<?php
require_once __DIR__ . '/../../app/bootstrap.php';
require_admin();

$counts = [
    'events' => (int) $pdo->query('SELECT COUNT(*) FROM events')->fetchColumn(),
    'users' => (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'bookings' => (int) $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'confirmed'")->fetchColumn(),
];
$pageTitle = 'Панель администратора — Eventora';
require __DIR__ . '/../layouts/header.php';
?>

<section>
    <span class="eyebrow">Управление Eventora</span>
    <h1>Панель администратора</h1>
    <p class="muted">Здравствуйте, <?= e($_SESSION['user_name'] ?? 'администратор') ?>. Здесь можно управлять содержимым и бронированиями.</p>

    <div class="stats-grid">
        <div class="stat-card"><strong><?= $counts['events'] ?></strong><span>Мероприятий в каталоге</span></div>
        <div class="stat-card"><strong><?= $counts['users'] ?></strong><span>Учётных записей</span></div>
        <div class="stat-card"><strong><?= $counts['bookings'] ?></strong><span>Активных бронирований</span></div>
    </div>

    <div class="admin-grid">
        <article class="panel"><h2>Мероприятия</h2><p class="muted">Добавляйте события, обновляйте их и удаляйте устаревшие записи.</p><a class="button" href="/views/admin/events.php">Управлять мероприятиями</a></article>
        <article class="panel"><h2>Бронирования</h2><p class="muted">Просматривайте заказы и отменяйте бронирования с возвратом билетов.</p><a class="button" href="/views/admin/bookings.php">Просмотреть бронирования</a></article>
        <article class="panel"><h2>Администраторы</h2><p class="muted">Создавайте дополнительные учётные записи с ролью администратора.</p><a class="button" href="/views/admin/create_admin.php">Создать администратора</a></article>
    </div>

    <p><a href="/dashboard.php">← Вернуться в личный кабинет</a></p>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
