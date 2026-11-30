
<?php

/**
 * Главная страница административной панели Eventora.
 *
 * Передаёт управление административному контроллеру.
 *
 * @package Eventora
 */

require_once __DIR__ . '/init.php';

if (!isLoggedIn() || ($_SESSION['user_role'] ?? '') !== 'admin') {
    http_response_code(403);
    header('Location: login.php');
    exit;
}

$adminController = new AdminController($pdo);
$page = $_GET['page'] ?? 'dashboard';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrfToken();
}

$errors = [];
$message = '';
$old = $_POST;

switch ($page) {
    case 'users':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (($_POST['action'] ?? '') === 'create_admin') {
                $result = $adminController->createAdmin($_POST);
                $errors = $result['errors'] ?? [];
                $message = $result['message'] ?? '';
            } elseif (($_POST['action'] ?? '') === 'delete_user') {
                $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
                $message = $id && $adminController->deleteUser((int) $id)
                    ? 'Пользователь удалён.'
                    : 'Не удалось удалить пользователя. Нельзя удалить собственную учётную запись.';
            } elseif (($_POST['action'] ?? '') === 'update_role') {
                $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
                $role = $_POST['role'] ?? '';
                $message = $id && $adminController->updateRole((int) $id, $role)
                    ? 'Роль пользователя обновлена.'
                    : 'Не удалось изменить роль. Проверьте пользователя и выбранную роль.';
            }
        }
        $users = $adminController->getUsers();
        $pageTitle = 'Управление пользователями';
        break;

    case 'event_create':
        $categories = $adminController->getCategories();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $adminController->createEvent($_POST);
                header('Location: admin.php?page=events');
                exit;
            } catch (Throwable $e) {
                $errors = [$e->getMessage()];
            }
        }
        $pageTitle = 'Создание мероприятия';
        break;

    case 'event_edit':
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $event = $id ? $adminController->eventModelGetById((int) $id) : false;
        $categories = $adminController->getCategories();
        if (!$event) {
            http_response_code(404);
            $event = [];
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $adminController->updateEvent((int) $id, $_POST);
                header('Location: admin.php?page=events');
                exit;
            } catch (Throwable $e) {
                $errors = [$e->getMessage()];
            }
        }
        $pageTitle = 'Редактирование мероприятия';
        break;

    case 'event_delete':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
            try {
                $deleted = $id && $adminController->deleteEvent((int) $id);
                $message = $deleted
                    ? 'Мероприятие удалено.'
                    : 'Мероприятие не найдено.';
            } catch (PDOException $e) {
                error_log('Event deletion error: ' . $e->getMessage());
                $errors[] = 'Нельзя удалить мероприятие, пока с ним связаны бронирования.';
            }
            $events = $adminController->getEvents();
            $page = 'events';
            $pageTitle = 'Управление мероприятиями';
            break;
        }
        header('Location: admin.php?page=events');
        exit;

    case 'categories':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $action = $_POST['action'] ?? '';
                if ($action === 'create') {
                    $adminController->createCategory($_POST);
                    $message = 'Категория создана.';
                } elseif ($action === 'update') {
                    $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
                    $adminController->updateCategory((int) $id, $_POST);
                    $message = 'Категория обновлена.';
                } elseif ($action === 'delete') {
                    $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
                    $adminController->deleteCategory((int) $id);
                    $message = 'Категория удалена.';
                }
            } catch (InvalidArgumentException $e) {
                $errors = [$e->getMessage()];
            } catch (PDOException $e) {
                error_log('Category management error: ' . $e->getMessage());
                $errors = ['Не удалось сохранить категорию. Возможно, категория с таким названием уже существует или она используется мероприятиями.'];
            }
        }
        $categories = $adminController->getCategories();
        $pageTitle = 'Управление категориями';
        break;

    case 'bookings':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
            try {
                if ($action === 'status' && $id) {
                    $message = $adminController->updateBookingStatus((int) $id, $_POST['status'] ?? '')
                        ? 'Статус бронирования обновлён.'
                        : 'Не удалось обновить статус бронирования.';
                } elseif ($action === 'delete' && $id) {
                    $message = $adminController->deleteBooking((int) $id)
                        ? 'Бронирование удалено.'
                        : 'Бронирование не найдено.';
                }
            } catch (Throwable $e) {
                error_log('Booking administration error: ' . $e->getMessage());
                $errors[] = 'Не удалось выполнить операцию с бронированием.';
            }
        }
        $bookings = $adminController->getBookings();
        $pageTitle = 'Управление бронированиями';
        break;

    case 'tickets':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ticketModel = new Ticket($pdo);
            $action = $_POST['action'] ?? '';
            $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
            try {
                if ($action === 'status' && $id) {
                    $message = $ticketModel->updateStatus((int) $id, $_POST['status'] ?? '')
                        ? 'Статус билета обновлён.'
                        : 'Не удалось обновить статус билета.';
                } elseif ($action === 'delete' && $id) {
                    $message = $ticketModel->delete((int) $id)
                        ? 'Билет удалён.'
                        : 'Билет не найден.';
                }
            } catch (Throwable $e) {
                error_log('Ticket administration error: ' . $e->getMessage());
                $errors[] = 'Не удалось выполнить операцию с билетом.';
            }
        }
        $tickets = (new Ticket($pdo))->getAll();
        $pageTitle = 'Управление билетами';
        break;

    case 'events':
        $events = $adminController->getEvents();
        $pageTitle = 'Управление мероприятиями';
        break;

    default:
        $data = $adminController->dashboard();
        $totalUsers = count($data['users']);
        $totalEvents = count($data['events']);
        $totalBookings = count($data['bookings']);
        $totalCategories = count($data['categories']);
        $totalTickets = (int) $pdo->query('SELECT COUNT(*) FROM tickets')->fetchColumn();
        $pageTitle = 'Панель администратора';
        break;
}

require_once __DIR__ . '/views/layouts/header.php';

$views = [
    'dashboard' => 'views/admin/dashboard.php',
    'users' => 'views/admin/users.php',
    'events' => 'views/admin/events.php',
    'event_create' => 'views/admin/event_create.php',
    'event_edit' => 'views/admin/event_edit.php',
    'categories' => 'views/admin/categories.php',
    'bookings' => 'views/admin/bookings.php',
    'tickets' => 'views/admin/tickets.php'
];

require_once __DIR__ . '/' . ($views[$page] ?? $views['dashboard']);
require_once __DIR__ . '/views/layouts/footer.php';
