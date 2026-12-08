<?php
require_once __DIR__ . '/app/bootstrap.php';
$search = form_string($_GET, 'q');
$category = form_string($_GET, 'category');
$categories = ['Музыка', 'Образование', 'Искусство', 'Спорт', 'Технологии'];
$events = $eventModel->upcoming($search, in_array($category, $categories, true) ? $category : '');
$spotlight = $events[0] ?? null;
$icons = [
    'Музыка' => '♫',
    'Образование' => '✎',
    'Искусство' => '◈',
    'Спорт' => '↗',
    'Технологии' => '⌘',
];
$pageTitle = 'Eventora — находи события, которые вдохновляют';
require __DIR__ . '/views/layouts/header.php';
?>
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">Твоя жизнь — не в черновике</span>
        <h1>Планы, которые<br>становятся историями.</h1>
        <p>Открывай события своего города, находи единомышленников и бронируй билеты без лишних шагов.</p>
        <div class="hero-actions">
            <a class="button" href="#events">Найти событие</a>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a class="button button-secondary" href="/register.php">Присоединиться</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="hero-visual" aria-hidden="true">
        <div class="hero-orbit hero-orbit-back"></div>
        <div class="hero-orbit hero-orbit-front"></div>
        <div class="hero-ticket">
            <?php if ($spotlight !== null): ?>
                <span class="hero-ticket-label"><?= e($spotlight['category']) ?> · БЛИЖАЙШЕЕ СОБЫТИЕ</span>
                <span class="hero-ticket-icon"><?= e($icons[$spotlight['category']] ?? '✦') ?></span>
                <strong><?= e($spotlight['title']) ?></strong>
                <span class="hero-ticket-place"><?= e(format_event_date((string) $spotlight['event_date'])) ?></span>
                <span class="hero-ticket-place"><?= e($spotlight['location']) ?></span>
                <span class="hero-ticket-footer"><span>EVENTORA</span><span>✦</span></span>
            <?php else: ?>
                <span class="hero-ticket-label">EVENTORA · ОТКРОЙ СВОЁ СОБЫТИЕ</span>
                <span class="hero-ticket-icon">✦</span>
                <strong>Выбери событие по душе</strong>
                <span class="hero-ticket-place">Музыка, спорт, искусство и технологии</span>
                <span class="hero-ticket-footer"><span>EVENTORA</span><span>✦</span></span>
            <?php endif; ?>
        </div>
    </div>
</section>

<section id="events">
    <div class="section-heading">
        <div>
            <span class="eyebrow">Выбери своё</span>
            <h1>Скоро в городе</h1>
            <p>Подборка предстоящих событий — ищи по названию, месту и категории.</p>
        </div>
    </div>

    <form class="search-panel" action="/index.php" method="get">
        <div class="search-fields">
            <div class="field">
                <label for="q">Что ищем?</label>
                <input id="q" name="q" type="search" maxlength="100" value="<?= e($search) ?>" placeholder="Название или место">
            </div>
            <div class="field">
                <label for="category">Категория</label>
                <select id="category" name="category">
                    <option value="">Все категории</option>
                    <?php foreach ($categories as $option): ?>
                        <option value="<?= e($option) ?>" <?= $category === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="search-submit">
                <button class="button" type="submit">Найти события</button>
            </div>
        </div>
    </form>
    <?php if ($events !== []): ?>
        <div class="event-grid">
            <?php foreach ($events as $event): ?>
                <article class="event-card">
                    <div class="event-art" data-category="<?= e($event['category']) ?>" aria-hidden="true">
                        <span class="event-icon"><?= e($icons[$event['category']] ?? '✦') ?></span>
                        <span class="event-category"><?= e($event['category']) ?></span>
                    </div>
                    <div class="event-body">
                        <h2><a href="/event_details.php?id=<?= (int) $event['id'] ?>"><?= e($event['title']) ?></a></h2>
                        <p><?= e(text_excerpt((string) $event['description'], 130)) ?></p>
                        <div class="event-meta">
                            <span>◷ <?= e(format_event_date((string) $event['event_date'])) ?></span>
                            <span>⌖ <?= e($event['location']) ?></span>
                            <?php if ($event['accessible']): ?><span>♿ Доступная среда</span><?php endif; ?>
                        </div>
                        <div class="event-price">
                            <div><strong><?= e(number_format((float) $event['price'], 2)) ?> MDL</strong><br><span><?= (int) $event['available_tickets'] ?> билетов доступно</span></div>
                            <a class="button button-small" href="/event_details.php?id=<?= (int) $event['id'] ?>">Подробнее</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <h2>Пока ничего не найдено</h2>
            <p>Попробуйте изменить запрос или посмотреть все категории.</p>
            <a class="button button-secondary" href="/index.php">Сбросить поиск</a>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/views/layouts/footer.php'; ?>
