
<?php

/**
 * Контроллер AdminController.
 *
 * Отвечает за административную панель Eventora
 * и управление данными приложения.
 */
class AdminController
{
    /**
     * Модель пользователей.
     *
     * @var User
     */
    private User $userModel;

    /**
     * Модель мероприятий.
     *
     * @var Event
     */
    private Event $eventModel;

    /**
     * Модель категорий.
     *
     * @var Category
     */
    private Category $categoryModel;

    /**
     * Модель бронирований.
     *
     * @var Booking
     */
    private Booking $bookingModel;

    /**
     * Конструктор контроллера.
     *
     * @param PDO $pdo Подключение к базе данных.
     */
    public function __construct(PDO $pdo)
    {
        $this->userModel = new User($pdo);
        $this->eventModel = new Event($pdo);
        $this->categoryModel = new Category($pdo);
        $this->bookingModel = new Booking($pdo);
    }

    /**
     * Проверяет права администратора.
     *
     * @return void
     * @throws RuntimeException Если пользователь не является администратором.
     */
    private function requireAdmin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['user_role'] ?? '') !== 'admin'
        ) {
            http_response_code(403);
            throw new RuntimeException(
                'Доступ запрещён. Требуются права администратора.'
            );
        }
    }

    /**
     * Получает данные для административной панели.
     *
     * @return array Основные данные приложения.
     */
    public function dashboard(): array
    {
        $this->requireAdmin();

        return [
            'users' => $this->userModel->getAll(),
            'events' => $this->eventModel->getAll(),
            'categories' => $this->categoryModel->getAll(),
            'bookings' => $this->bookingModel->getAll()
        ];
    }

    /**
     * Получает список пользователей.
     *
     * @return array Список пользователей.
     */
    public function getUsers(): array
    {
        $this->requireAdmin();

        return $this->userModel->getAll();
    }

    /**
     * Создаёт новую учётную запись администратора.
     *
     * @param array $data Данные нового администратора.
     * @return array Результат создания.
     */
    public function createAdmin(array $data): array
    {
        $this->requireAdmin();

        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        $errors = [];

        if (utf8Length($name) < 2 || utf8Length($name) > 100) {
            $errors[] = 'Имя должно содержать от 2 до 100 символов.';
        }

        if (strlen($email) > 200 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Введите корректный email длиной не более 200 символов.';
        }

        if (strlen($password) < 8 || strlen($password) > 72) {
            $errors[] = 'Пароль должен содержать от 8 до 72 байт.';
        }

        if ($this->userModel->getByEmail($email)) {
            $errors[] = 'Пользователь с таким email уже существует.';
        }

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }

        try {
            $id = $this->userModel->create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => 'admin'
            ]);

            return [
                'success' => true,
                'message' => 'Администратор успешно создан.',
                'id' => $id
            ];

        } catch (PDOException $e) {
            error_log('Admin creation error: ' . $e->getMessage());

            return [
                'success' => false,
                'errors' => ['Не удалось создать администратора.']
            ];
        }
    }

    /**
     * Удаляет пользователя.
     *
     * @param int $id Идентификатор пользователя.
     * @return bool Результат удаления.
     */
    public function deleteUser(int $id): bool
    {
        $this->requireAdmin();

        if ($id < 1 || $id === (int) $_SESSION['user_id']) {
            return false;
        }

        return $this->userModel->delete($id);
    }

    /**
     * Изменяет роль пользователя.
     *
     * @param int $id Идентификатор пользователя.
     * @param string $role Новая роль.
     * @return bool Результат изменения.
     */
    public function updateRole(int $id, string $role): bool
    {
        $this->requireAdmin();

        if ($id === (int) $_SESSION['user_id']) {
            return false;
        }

        return $this->userModel->updateRole($id, $role);
    }

    /**
     * Получает список мероприятий.
     *
     * @return array Список мероприятий.
     */
    public function getEvents(): array
    {
        $this->requireAdmin();

        return $this->eventModel->getAll();
    }

    /**
     * Получает мероприятие для формы редактирования.
     *
     * @param int $id Идентификатор мероприятия.
     * @return array|false Данные мероприятия.
     */
    public function eventModelGetById(int $id): array|false
    {
        $this->requireAdmin();
        return $this->eventModel->getById($id);
    }

    /**
     * Создаёт мероприятие.
     *
     * @param array $data Данные мероприятия.
     * @return int Идентификатор созданного мероприятия.
     */
    public function createEvent(array $data): int
    {
        $this->requireAdmin();

        $data['organizer_id'] = (int) $_SESSION['user_id'];

        return $this->eventModel->create($data);
    }

    /**
     * Редактирует мероприятие.
     *
     * @param int $id Идентификатор мероприятия.
     * @param array $data Новые данные.
     * @return bool Результат обновления.
     */
    public function updateEvent(int $id, array $data): bool
    {
        $this->requireAdmin();

        return $this->eventModel->update($id, $data);
    }

    /**
     * Удаляет мероприятие.
     *
     * @param int $id Идентификатор мероприятия.
     * @return bool Результат удаления.
     */
    public function deleteEvent(int $id): bool
    {
        $this->requireAdmin();

        return $this->eventModel->delete($id);
    }

    /**
     * Получает список категорий.
     *
     * @return array Список категорий.
     */
    public function getCategories(): array
    {
        $this->requireAdmin();

        return $this->categoryModel->getAll();
    }

    /**
     * Создаёт категорию.
     *
     * @param array $data Данные категории.
     * @return int Идентификатор созданной категории.
     */
    public function createCategory(array $data): int
    {
        $this->requireAdmin();

        return $this->categoryModel->create($data);
    }

    /**
     * Редактирует категорию.
     *
     * @param int $id Идентификатор категории.
     * @param array $data Новые данные категории.
     * @return bool Результат обновления.
     */
    public function updateCategory(int $id, array $data): bool
    {
        $this->requireAdmin();

        return $this->categoryModel->update($id, $data);
    }

    /**
     * Удаляет категорию.
     *
     * @param int $id Идентификатор категории.
     * @return bool Результат удаления.
     */
    public function deleteCategory(int $id): bool
    {
        $this->requireAdmin();

        return $this->categoryModel->delete($id);
    }

    /**
     * Получает все бронирования.
     *
     * @return array Список бронирований.
     */
    public function getBookings(): array
    {
        $this->requireAdmin();

        return $this->bookingModel->getAll();
    }

    /**
     * Изменяет статус бронирования.
     *
     * @param int $id Идентификатор бронирования.
     * @param string $status Новый статус.
     * @return bool Результат изменения.
     */
    public function updateBookingStatus(
        int $id,
        string $status
    ): bool {
        $this->requireAdmin();

        return $this->bookingModel->updateStatus($id, $status);
    }

    /**
     * Удаляет бронирование.
     *
     * @param int $id Идентификатор бронирования.
     * @return bool Результат удаления.
     */
    public function deleteBooking(int $id): bool
    {
        $this->requireAdmin();

        return $this->bookingModel->delete($id);
    }
}

