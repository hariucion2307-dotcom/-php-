
<?php
/**
 * Страница управления пользователями.
 *
 * Отображает список зарегистрированных пользователей
 * платформы Eventora и их основные данные.
 *
 * @package Eventora
 */

$pageTitle = 'Управление пользователями';

$users = $users ?? [];
?>

<div class="container">
    <div class="admin-users">

        <h1>Управление пользователями</h1>

        <p>Список зарегистрированных пользователей Eventora.</p>

        <?php if (!empty($message)): ?><div class="success-message"><?= e($message) ?></div><?php endif; ?>
        <?php if (!empty($errors)): ?>
            <div class="error-message"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div>
        <?php endif; ?>

        <form method="POST" class="admin-card" data-validate>
            <?= csrfField() ?>
            <input type="hidden" name="action" value="create_admin">
            <h2>Создать администратора</h2>
            <div class="form-group">
                <label for="admin-name">Имя</label>
                <input id="admin-name" name="name" minlength="2" maxlength="100" required>
            </div>
            <div class="form-group">
                <label for="admin-email">Email</label>
                <input id="admin-email" name="email" type="email" maxlength="200" required>
            </div>
            <div class="form-group">
                <label for="admin-password">Пароль</label>
                <input id="admin-password" name="password" type="password" minlength="8" maxlength="72" required>
            </div>
            <button type="submit" class="btn">Создать администратора</button>
        </form>

        <?php if (!empty($users)): ?>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Имя</th>
                        <th>Email</th>
                        <th>Роль</th>
                        <th>Дата регистрации</th>
                        <th>Действия</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= e($user['id']) ?></td>

                            <td><?= e($user['name']) ?></td>

                            <td><?= e($user['email']) ?></td>

                            <td><?= e($user['role']) ?></td>

                            <td><?= e($user['created_at']) ?></td>
                            <td>
                                <?php if ((int)$user['id'] !== (int)$_SESSION['user_id']): ?>
                                    <form method="POST" style="display:inline">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="action" value="update_role">
                                        <input type="hidden" name="id" value="<?= e($user['id']) ?>">
                                        <select name="role">
                                            <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>user</option>
                                            <option value="organizer" <?= $user['role'] === 'organizer' ? 'selected' : '' ?>>organizer</option>
                                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                                        </select>
                                        <button type="submit">Сохранить роль</button>
                                    </form>
                                    <form method="POST" style="display:inline" onsubmit="return confirm('Удалить пользователя?')">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="action" value="delete_user">
                                        <input type="hidden" name="id" value="<?= e($user['id']) ?>">
                                        <button type="submit" class="btn-danger">Удалить</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>

            <p>Зарегистрированных пользователей пока нет.</p>

        <?php endif; ?>

    </div>
</div>
