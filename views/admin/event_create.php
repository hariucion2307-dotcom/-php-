
<?php

/**
 * Форма создания нового мероприятия.
 *
 * Используется администратором для добавления
 * новых мероприятий на платформу Eventora.
 *
 * @package Eventora
 */

$pageTitle = 'Создание мероприятия';

/**
 * Получаем ошибки валидации.
 *
 * @var array $errors
 */
$errors = $errors ?? [];

/**
 * Получаем ранее введённые данные.
 *
 * @var array $old
 */
$old = $old ?? [];

/**
 * Получаем список категорий мероприятий.
 *
 * @var array $categories
 */
$categories = $categories ?? [];

?>

<div class="container">

    <div class="admin-event-create">

        <div class="page-header">

            <h1>Создание мероприятия</h1>

            <p>
                Заполните форму, чтобы добавить новое мероприятие
                на платформу Eventora.
            </p>

        </div>

        <!-- Сообщения об ошибках -->

        <?php if (!empty($errors)): ?>

            <div class="error-message">

                <?php foreach ($errors as $error): ?>

                    <p><?= e($error) ?></p>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>


        <!-- Форма создания мероприятия -->

        <div class="admin-card">

            <form method="POST" action="" data-validate>
                <?= csrfField() ?>

                <div class="form-group">

                    <label for="title">
                        Название мероприятия
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="<?= e($old['title'] ?? '') ?>"
                        placeholder="Введите название мероприятия"
                        minlength="2"
                        maxlength="200"
                        required
                    >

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

                <div class="form-group">

                    <label for="description">
                        Описание мероприятия
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Расскажите подробнее о мероприятии"
                        minlength="10"
                        maxlength="5000"
                        required
                    ><?= e($old['description'] ?? '') ?></textarea>

                </div>


                <div class="form-group">

                    <label for="event_date">
                        Дата и время проведения
                    </label>

                    <input
                        type="datetime-local"
                        id="event_date"
                        name="event_date"
                        value="<?= e($old['event_date'] ?? '') ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="location">
                        Место проведения
                    </label>

                    <input
                        type="text"
                        id="location"
                        name="location"
                        value="<?= e($old['location'] ?? '') ?>"
                        placeholder="Введите адрес или название места"
                        minlength="2"
                        maxlength="200"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="price">
                        Цена билета
                    </label>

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

                    <label for="available_tickets">
                        Количество доступных билетов
                    </label>

                    <input
                        type="number"
                        id="available_tickets"
                        name="available_tickets"
                        value="<?= e($old['available_tickets'] ?? '0') ?>"
                        min="0"
                        step="1"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="category_id">
                        Категория мероприятия
                    </label>

                    <select
                        id="category_id"
                        name="category_id"
                        required
                    >

                        <option value="">
                            Выберите категорию
                        </option>

                        <?php foreach ($categories as $category): ?>

                            <option
                                value="<?= e($category['id'] ?? '') ?>"
                                <?= (string)($old['category_id'] ?? '') === (string)($category['id'] ?? '') ? 'selected' : '' ?>
                            >
                                <?= e($category['name'] ?? '') ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- Кнопки формы -->

                <div class="form-actions">

                    <button type="submit" class="btn-primary">
                        Создать мероприятие
                    </button>

                    <a
                        href="admin.php?page=events"
                        class="btn-secondary"
                    >
                        Отмена
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>


