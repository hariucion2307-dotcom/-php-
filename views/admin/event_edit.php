
<?php
/**
 * Страница редактирования мероприятия.
 *
 * Позволяет администратору изменять информацию
 * о существующем мероприятии в Eventora.
 *
 * @package Eventora
 */

$pageTitle = 'Редактирование мероприятия';

/**
 * Данные мероприятия.
 *
 * @var array
 */
$event = $event ?? [];

/**
 * Данные формы.
 *
 * При первой загрузке используются данные мероприятия,
 * а после ошибки — ранее введённые значения.
 *
 * @var array
 */
$old = $old ?? $event;

/**
 * Список доступных категорий.
 *
 * @var array
 */
$categories = $categories ?? [];

/**
 * Ошибки проверки формы.
 *
 * @var array
 */
$errors = $errors ?? [];
?>

<div class="container">
    <div class="admin-card">

        <div class="page-header">
            <div>
                <h1>Редактирование мероприятия</h1>
                <p>Измените необходимую информацию о мероприятии.</p>
            </div>

        </div>

        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" data-validate>
            <?= csrfField() ?>

            <div class="form-group">
                <label for="title">Название мероприятия</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= e($old['title'] ?? '') ?>"
                    minlength="2"
                    maxlength="200"
                    required
                >
            </div>

            <div class="form-group">
                <label for="description">Описание</label>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    minlength="10"
                    maxlength="5000"
                    required
                ><?= e($old['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="event_date">Дата и время</label>
                <input
                    type="datetime-local"
                    id="event_date"
                    name="event_date"
                    value="<?= e(
                        !empty($old['event_date'])
                            ? date('Y-m-d\TH:i', strtotime($old['event_date']))
                            : ''
                    ) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="location">Место проведения</label>
                <input
                    type="text"
                    id="location"
                    name="location"
                    value="<?= e($old['location'] ?? '') ?>"
                    minlength="2"
                    maxlength="200"
                    required
                >
            </div>

            <div class="form-group">
                <label for="price">Цена билета</label>
                <input
                    type="number"
                    id="price"
                    name="price"
                    value="<?= e($old['price'] ?? '0') ?>"
                    min="0"
                    step="0.01"
                    required
                >
            </div>

            <div class="form-group">
                <label for="available_tickets">Количество билетов</label>
                <input
                    type="number"
                    id="available_tickets"
                    name="available_tickets"
                    value="<?= e($old['available_tickets'] ?? '0') ?>"
                    min="0"
                    required
                >
            </div>

            <div class="form-group">
                <label for="category_id">Категория</label>
                <select
                    id="category_id"
                    name="category_id"
                    required
                >
                    <option value="">Выберите категорию</option>

                    <?php foreach ($categories as $category): ?>
                        <option
                            value="<?= e($category['id']) ?>"
                            <?= (string)($old['category_id'] ?? '') === (string)$category['id']
                                ? 'selected'
                                : '' ?>
                        >
                            <?= e($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="image">Ссылка на фотографию (URL)</label>
                <input
                    type="url"
                    id="image"
                    name="image"
                    value="<?= e($old['image'] ?? '') ?>"
                    placeholder="https://images.unsplash.com/..."
                    maxlength="255"
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    Сохранить изменения
                </button>

                <a href="admin.php?page=events" class="btn-secondary">
                    Отмена
                </a>
            </div>

        </form>

    </div>
</div>
