<?php
declare(strict_types=1);
/**
 * Читает и управляет записями о мероприятиях.
 */
final class Event
{
    /**
     * Создаёт модель мероприятий для работы с PostgreSQL.
     *
     * @param PDO $pdo Активное соединение с базой данных.
     */
    public function __construct(private PDO $pdo)
    {
    }
    /**
     * Находит предстоящие мероприятия с учётом текста поиска и категории.
     *
     * @param string $search Текст для поиска в названии и месте проведения.
     * @param string $category Точная категория для фильтрации, если задана.
     * @return list<array<string,mixed>> Найденные мероприятия в порядке даты.
     */
    public function upcoming(string $search = '', string $category = ''): array
    {
        $conditions = ['event_date >= CURRENT_TIMESTAMP'];
        $parameters = [];
        if ($search !== '') {
            $conditions[] = '(title ILIKE :title_search OR location ILIKE :location_search)';
            $parameters['title_search'] = '%' . $search . '%';
            $parameters['location_search'] = '%' . $search . '%';
        }
        if ($category !== '') {
            $conditions[] = 'category = :category';
            $parameters['category'] = $category;
        }
        $sql = 'SELECT * FROM events WHERE ' . implode(' AND ', $conditions)
            . ' ORDER BY event_date ASC';
        $statement = $this->pdo->prepare($sql);
        $statement->execute($parameters);
        return $statement->fetchAll();
    }
    /**
     * Находит мероприятие по идентификатору.
     *
     * @param int $id Идентификатор мероприятия.
     * @return array<string,mixed>|null Данные мероприятия или null, если запись отсутствует.
     */
    public function find(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM events WHERE id = :id');
        $statement->execute(['id' => $id]);
        $event = $statement->fetch();

        return $event === false ? null : $event;
    }
    /**
     * Возвращает все мероприятия для управления администратором.
     *
     * @return list<array<string,mixed>> Мероприятия в порядке даты.
     */
    public function all(): array
    {
        return $this->pdo->query('SELECT * FROM events ORDER BY event_date ASC')->fetchAll();
    }
    /**
     * Добавляет мероприятие и назначает его организатора.
     *
     * @param array<string,mixed> $data Проверенные поля мероприятия.
     * @param int $organizerId Идентификатор администратора, создающего мероприятие.
     * @return int Идентификатор созданного мероприятия.
     */
    public function create(array $data, int $organizerId): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO events
                (title, description, event_date, location, category, price, capacity, available_tickets, accessible, organizer_id)
             VALUES
                (:title, :description, :event_date, :location, :category, :price, :capacity, :capacity, :accessible, :organizer_id)
             RETURNING id'
        );
        $statement->execute([
            'title' => $data['title'],
            'description' => $data['description'],
            'event_date' => $data['event_date'],
            'location' => $data['location'],
            'category' => $data['category'],
            'price' => $data['price'],
            'capacity' => $data['capacity'],
            'accessible' => $data['accessible'] ? 'true' : 'false',
            'organizer_id' => $organizerId,
        ]);

        return (int) $statement->fetchColumn();
    }
    /**
     * Обновляет мероприятие, сохраняя действительность подтверждённых бронирований.
     *
     * @param int $id Идентификатор мероприятия.
     * @param array<string,mixed> $data Проверенные поля мероприятия.
     * @return void
     * @throws DomainException Если новая вместимость меньше уже забронированного количества билетов.
     */
    public function update(int $id, array $data): void
    {
        $this->pdo->beginTransaction();
        try {
            $eventLock = $this->pdo->prepare('SELECT id FROM events WHERE id = :id FOR UPDATE');
            $eventLock->execute(['id' => $id]);
            if ($eventLock->fetchColumn() === false) {
                throw new DomainException('Мероприятие не найдено.');
            }
            $reservedStatement = $this->pdo->prepare(
                "SELECT COALESCE(SUM(quantity), 0)
                 FROM bookings
                 WHERE event_id = :id AND status = 'confirmed'"
            );
            $reservedStatement->execute(['id' => $id]);
            $reserved = (int) $reservedStatement->fetchColumn();

            if ($data['capacity'] < $reserved) {
                throw new DomainException('Количество мест нельзя уменьшить ниже числа уже забронированных билетов.');
            }
            $statement = $this->pdo->prepare(
                'UPDATE events
                 SET title = :title,
                     description = :description,
                     event_date = :event_date,
                     location = :location,
                     category = :category,
                     price = :price,
                     capacity = :capacity,
                     available_tickets = :available,
                     accessible = :accessible
                 WHERE id = :id'
            );
            $statement->execute([
                'id' => $id,
                'title' => $data['title'],
                'description' => $data['description'],
                'event_date' => $data['event_date'],
                'location' => $data['location'],
                'category' => $data['category'],
                'price' => $data['price'],
                'capacity' => $data['capacity'],
                'available' => $data['capacity'] - $reserved,
                'accessible' => $data['accessible'] ? 'true' : 'false',
            ]);
            if ($statement->rowCount() === 0 && $this->find($id) === null) {
                throw new DomainException('Мероприятие не найдено.');
            }
            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }
    /**
     * Удаляет мероприятие, у которого нет записей о бронировании.
     *
     * @param int $id Идентификатор мероприятия.
     * @return bool True, если запись была удалена.
     */
    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare('DELETE FROM events WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }
}
