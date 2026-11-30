

<?php

/**
 * Страница управления категориями мероприятий.
 *
 * Позволяет администратору просматривать список
 * категорий мероприятий платформы Eventora.
 *
 * @package Eventora
 */

$pageTitle = 'Управление категориями';

/**
 * Получаем список категорий.
 *
 * @var array $categories
 */
$categories = $categories ?? [];

?>

<div class="container">
    <div class="admin-categories">

        <div class="page-header">

            <h1>Управление категориями</h1>

            <p>
                Просмотр категорий мероприятий
                платформы Eventora.
            </p>

        </div>

        <div class="admin-card">
            <?= !empty($message) ? '<div class="success-message">' . e($message) . '</div>' : '' ?>
            <?php if (!empty($errors)): ?><div class="error-message"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>

            <form method="POST" data-validate>
                <?= csrfField() ?>
                <input type="hidden" name="action" value="create">
                <div class="form-group"><label for="category-name">Название</label><input id="category-name" name="name" maxlength="100" required></div>
                <div class="form-group"><label for="category-description">Описание</label><textarea id="category-description" name="description" rows="3"></textarea></div>
                <button type="submit" class="btn">Добавить категорию</button>
            </form>

            <div class="admin-card-header">

                <h2>Список категорий</h2>

                <span class="category-count">
                    Всего: <?= count($categories) ?>
                </span>

            </div>

            <?php if (!empty($categories)): ?>

                <div class="table-responsive">

                    <table class="admin-table">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Название категории</th>
                                <th>Описание</th>
                                <th>Действия</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($categories as $category): ?>

                                <tr>

                                    <td>
                                        <?= e($category['id'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= e($category['name'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= e($category['description'] ?? '') ?>
                                    </td>
                                    <td>
                                        <form method="POST" style="display:inline">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="update">
                                            <input type="hidden" name="id" value="<?= e($category['id']) ?>">
                                            <input name="name" value="<?= e($category['name']) ?>" maxlength="100" required>
                                            <input name="description" value="<?= e($category['description'] ?? '') ?>">
                                            <button type="submit">Сохранить</button>
                                        </form>
                                        <form method="POST" style="display:inline" onsubmit="return confirm('Удалить категорию?')">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= e($category['id']) ?>">
                                            <button type="submit" class="btn-danger">Удалить</button>
                                        </form>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="empty-state">

                    <h3>Категорий пока нет</h3>

                    <p>
                        Категории мероприятий пока не добавлены.
                        Здесь они появятся после создания.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>
</div>
