<section class="auth-wrap">
    <div class="form-card">
        <span class="eyebrow">Каталог Eventora</span>
        <h1><?= e($formHeading) ?></h1>
        <p class="muted">Заполните данные мероприятия. Все поля, кроме доступной среды, обязательны.</p>
        <?php if ($errors !== []): ?>
            <ul class="error-list"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
        <?php endif; ?>
        <form method="post" action="<?= e($formAction) ?>">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="field"><label for="title">Название</label><input id="title" name="title" type="text" maxlength="140" value="<?= e($formValues['title'] ?? '') ?>" required></div>
            <div class="field"><label for="description">Описание</label><textarea id="description" name="description" maxlength="5000" required><?= e($formValues['description'] ?? '') ?></textarea></div>
            <div class="field"><label for="event_date">Дата и время</label><input id="event_date" name="event_date" type="datetime-local" value="<?= e($formValues['event_date'] ?? '') ?>" required></div>
            <div class="field"><label for="location">Место проведения</label><input id="location" name="location" type="text" maxlength="180" value="<?= e($formValues['location'] ?? '') ?>" required></div>
            <div class="field">
                <label for="category">Категория</label>
                <select id="category" name="category" required>
                    <option value="">Выберите категорию</option>
                    <?php foreach (['Музыка', 'Образование', 'Искусство', 'Спорт', 'Технологии'] as $option): ?>
                        <option value="<?= e($option) ?>" <?= ($formValues['category'] ?? '') === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field"><label for="price">Цена билета (MDL)</label><input id="price" name="price" type="number" min="0" max="1000000" step="0.01" value="<?= e($formValues['price'] ?? '') ?>" required></div>
            <div class="field"><label for="capacity">Общее количество билетов</label><input id="capacity" name="capacity" type="number" min="1" max="50000" step="1" value="<?= e($formValues['capacity'] ?? '') ?>" required></div>
            <label class="check-field"><input name="accessible" type="checkbox" value="1" <?= !empty($formValues['accessible']) ? 'checked' : '' ?>> На площадке есть доступная среда</label>
            <div class="button-row"><button class="button" type="submit"><?= e($submitLabel) ?></button><a class="button button-secondary" href="/views/admin/events.php">Отмена</a></div>
        </form>
    </div>
</section>
