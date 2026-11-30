
<?php

/**
 * Модель Event.
 *
 * Отвечает за получение, поиск, создание,
 * редактирование и удаление мероприятий.
 *
 * @package Eventora
 */
class Event
{
    /**
     * Подключение к базе данных.
     *
     * @var PDO
     */
    private PDO $pdo;

    /**
     * Конструктор модели Event.
     *
     * @param PDO $pdo Подключение к базе данных.
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Получает все мероприятия с названиями категорий.
     *
     * @return array Список мероприятий.
     */
    public function getAll(?int $limit = null): array
    {
        $sql = "SELECT events.*, categories.name AS category_name
                FROM events
                LEFT JOIN categories
                ON events.category_id = categories.id
                ORDER BY events.event_date ASC";

        $stmt = $this->pdo->prepare($sql . ($limit === null ? '' : ' LIMIT :limit'));
        if ($limit !== null) {
            $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        }
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Получает мероприятие по идентификатору.
     *
     * @param int $id Идентификатор мероприятия.
     * @return array|false Данные мероприятия или false.
     */
    public function getById(int $id): array|false
    {
        $sql = "SELECT events.*, categories.name AS category_name
                FROM events
                LEFT JOIN categories
                ON events.category_id = categories.id
                WHERE events.id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Ищет мероприятия по названию, описанию, месту и категории.
     *
     * @param string $search Поисковый запрос.
     * @param int|null $categoryId Идентификатор категории для фильтрации.
     * @return array Список найденных мероприятий.
     */
    public function search(string $search, ?int $categoryId = null): array
    {
        $search = trim($search);
        if (utf8Length($search) > 100) {
            throw new InvalidArgumentException('Поисковый запрос не должен превышать 100 символов.');
        }

        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = '(events.title ILIKE :search_title
                         OR events.location ILIKE :search_location
                         OR events.description ILIKE :search_description
                         OR categories.name ILIKE :search_category)';
            $searchPattern = '%' . $search . '%';
            $params['search_title'] = $searchPattern;
            $params['search_location'] = $searchPattern;
            $params['search_description'] = $searchPattern;
            $params['search_category'] = $searchPattern;
        }

        if ($categoryId !== null && $categoryId > 0) {
            $where[] = 'events.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        $sql = "SELECT events.*, categories.name AS category_name
                FROM events
                LEFT JOIN categories ON events.category_id = categories.id";

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY events.event_date ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Проверяет данные мероприятия.
     *
     * @param array $data Исходные данные.
     * @return array Проверенные данные.
     * @throws InvalidArgumentException При ошибке проверки.
     */
    private function validateData(array $data): array
    {
        $title = trim($data['title'] ?? '');
        $description = trim($data['description'] ?? '');
        $location = trim($data['location'] ?? '');
        $eventDate = trim($data['event_date'] ?? '');

        if (utf8Length($title) < 2 || utf8Length($title) > 200) {
            throw new InvalidArgumentException('Название должно содержать от 2 до 200 символов.');
        }

        if (utf8Length($description) < 10 || utf8Length($description) > 5000) {
            throw new InvalidArgumentException('Описание должно содержать от 10 до 5000 символов.');
        }

        if (utf8Length($location) < 2 || utf8Length($location) > 200) {
            throw new InvalidArgumentException('Место проведения должно содержать от 2 до 200 символов.');
        }

        if ($eventDate === '') {
            throw new InvalidArgumentException(
                'Укажите дату мероприятия.'
            );
        }

        try {
            $date = new DateTimeImmutable($eventDate);

            if ($date->format('Y-m-d') !== substr($eventDate, 0, 10)) {
                throw new InvalidArgumentException();
            }
        } catch (Exception $e) {
            throw new InvalidArgumentException(
                'Укажите корректную дату мероприятия.'
            );
        }

        if (
            !isset($data['price']) ||
            !is_numeric($data['price']) ||
            !is_finite((float) $data['price']) ||
            (float) $data['price'] < 0 ||
            (float) $data['price'] > 99999999.99
        ) {
            throw new InvalidArgumentException(
                'Цена должна быть неотрицательным числом.'
            );
        }

        $tickets = filter_var(
            $data['available_tickets'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($tickets === false || $tickets < 0) {
            throw new InvalidArgumentException(
                'Количество билетов должно быть целым неотрицательным числом.'
            );
        }

        $categoryId = $data['category_id'] ?? null;

        $categoryId = filter_var($categoryId, FILTER_VALIDATE_INT);
        if ($categoryId === false || $categoryId < 1) {
            throw new InvalidArgumentException('Выберите категорию мероприятия.');
        }

        $image = trim((string) ($data['image'] ?? ''));
        if ($image !== '') {
            $scheme = strtolower((string) parse_url($image, PHP_URL_SCHEME));
            if (
                strlen($image) > 255 ||
                !filter_var($image, FILTER_VALIDATE_URL) ||
                !in_array($scheme, ['http', 'https'], true)
            ) {
                throw new InvalidArgumentException('Укажите корректную ссылку на изображение (HTTP или HTTPS).');
            }
        }

        return [
            'title' => $title,
            'description' => $description,
            'event_date' => $eventDate,
            'location' => $location,
            'price' => (float) $data['price'],
            'available_tickets' => $tickets,
            'image' => $image !== '' ? $image : null,
            'category_id' => $categoryId
        ];
    }

    /**
     * Создаёт новое мероприятие.
     *
     * @param array $data Данные мероприятия.
     * @return int Идентификатор созданного мероприятия.
     */
    public function create(array $data): int
    {
        // Получаем ID организатора до проверки остальных данных.
        $organizerId = $data['organizer_id'] ?? null;

        if ($organizerId !== null && $organizerId !== '') {
            $organizerId = filter_var(
                $organizerId,
                FILTER_VALIDATE_INT
            );

            if ($organizerId === false || $organizerId < 1) {
                throw new InvalidArgumentException(
                    'Некорректный идентификатор организатора.'
                );
            }
        } else {
            $organizerId = null;
        }

        $data = $this->validateData($data);

        $sql = "INSERT INTO events
                (
                    title,
                    description,
                    event_date,
                    location,
                    price,
                    available_tickets,
                    image,
                    category_id,
                    organizer_id
                )
                VALUES
                (
                    :title,
                    :description,
                    :event_date,
                    :location,
                    :price,
                    :available_tickets,
                    :image,
                    :category_id,
                    :organizer_id
                )
                RETURNING id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'] ?: null,
            'event_date' => $data['event_date'],
            'location' => $data['location'],
            'price' => $data['price'],
            'available_tickets' => $data['available_tickets'],
            'image' => $data['image'] ?: null,
            'category_id' => $data['category_id'],
            'organizer_id' => $organizerId
        ]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Обновляет информацию о мероприятии.
     *
     * @param int $id Идентификатор мероприятия.
     * @param array $data Новые данные.
     * @return bool Результат обновления.
     */
    public function update(int $id, array $data): bool
    {
        $data = $this->validateData($data);

        $sql = "UPDATE events
                SET title = :title,
                    description = :description,
                    event_date = :event_date,
                    location = :location,
                    price = :price,
                    available_tickets = :available_tickets,
                    image = :image,
                    category_id = :category_id
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'] ?: null,
            'event_date' => $data['event_date'],
            'location' => $data['location'],
            'price' => $data['price'],
            'available_tickets' => $data['available_tickets'],
            'image' => $data['image'] ?: null,
            'category_id' => $data['category_id'],
            'id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Удаляет мероприятие по идентификатору.
     *
     * @param int $id Идентификатор мероприятия.
     * @return bool Результат удаления.
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM events WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }
}


