
<?php

/**
 * Контроллер мероприятий Eventora.
 *
 * Отвечает за получение и отображение мероприятий.
 *
 * @package Eventora
 */

require_once __DIR__ . '/../models/Event.php';

class EventController
{
    /**
     * Модель мероприятий.
     *
     * @var Event
     */
    private Event $eventModel;

    /**
     * Создаёт контроллер мероприятий.
     *
     * @param PDO $pdo Подключение к базе данных.
     */
    public function __construct(PDO $pdo)
    {
        $this->eventModel = new Event($pdo);
    }

    /**
     * Получает список всех мероприятий.
     *
     * @return array Список мероприятий.
     */
    public function index(?int $limit = null): array
    {
        return $this->eventModel->getAll($limit);
    }

    /**
     * Получает мероприятие по идентификатору.
     *
     * @param int $id Идентификатор мероприятия.
     * @return array|false Найденное мероприятие или false.
     */
    public function show(int $id)
    {
        return $this->eventModel->getById($id);
    }

    /**
     * Ищет мероприятия по тексту и категории.
     *
     * @param string $search Поисковая строка.
     * @param int|null $categoryId Идентификатор категории.
     * @return array Найденные мероприятия.
     */
    public function search(string $search, ?int $categoryId = null): array
    {
        return $this->eventModel->search($search, $categoryId);
    }
}
