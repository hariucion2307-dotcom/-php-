
<?php

/**
 * Модель Booking.
 *
 * Отвечает за создание, получение, изменение и удаление
 * бронирований билетов на мероприятия.
 *
 * @package Eventora
 */
class Booking
{
    /**
     * Подключение к базе данных.
     *
     * @var PDO
     */
    private PDO $pdo;

    /**
     * Конструктор модели Booking.
     *
     * @param PDO $pdo Подключение к базе данных.
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Получает все бронирования с информацией о пользователях и мероприятиях.
     *
     * @return array Список всех бронирований.
     */
    public function getAll(): array
    {
        $sql = "SELECT bookings.*,
                       users.name AS user_name,
                       users.email AS user_email,
                       events.title AS event_title
                FROM bookings
                INNER JOIN users ON bookings.user_id = users.id
                INNER JOIN events ON bookings.event_id = events.id
                ORDER BY bookings.booking_date DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    /**
     * Получает бронирования конкретного пользователя.
     *
     * @param int $userId Идентификатор пользователя.
     * @return array Список бронирований пользователя.
     */
    public function getByUserId(int $userId): array
    {
        $sql = "SELECT bookings.*,
                       events.title AS event_title,
                       events.event_date,
                       events.location
                FROM bookings
                INNER JOIN events ON bookings.event_id = events.id
                WHERE bookings.user_id = :user_id
                ORDER BY bookings.booking_date DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    /**
     * Получает бронирование по идентификатору.
     *
     * @param int $id Идентификатор бронирования.
     * @return array|false Данные бронирования или false, если оно не найдено.
     */
    public function getById(int $id): array|false
    {
        $sql = "SELECT * FROM bookings WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Создаёт новое бронирование.
     *
     * Проверяет доступность билетов и уменьшает их количество.
     * Использует транзакцию для сохранения целостности данных.
     *
     * @param array $data Данные бронирования.
     * @return int Идентификатор созданного бронирования.
     *
     * @throws Exception Если данные некорректны или билетов недостаточно.
     * @throws Throwable При ошибке выполнения операции.
     */
    public function create(array $data): int
    {
        $userId = filter_var(
            $data['user_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $eventId = filter_var(
            $data['event_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $quantity = filter_var(
            $data['quantity'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$userId || !$eventId || !$quantity || $quantity < 1) {
            throw new Exception('Некорректные данные бронирования.');
        }

        $ownsTransaction = !$this->pdo->inTransaction();
        if ($ownsTransaction) {
            $this->pdo->beginTransaction();
        }

        try {
            $sql = "SELECT id, price, available_tickets
                    FROM events
                    WHERE id = :event_id
                    FOR UPDATE";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['event_id' => $eventId]);

            $event = $stmt->fetch();

            if (!$event) {
                throw new Exception('Мероприятие не найдено.');
            }

            if ($quantity > (int) $event['available_tickets']) {
                throw new Exception('Недостаточно доступных билетов.');
            }

            $totalPrice = (float) $event['price'] * $quantity;

            $sql = "INSERT INTO bookings
                    (user_id, event_id, quantity, total_price, status)
                    VALUES
                    (:user_id, :event_id, :quantity, :total_price, 'pending')
                    RETURNING id";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                'user_id' => $userId,
                'event_id' => $eventId,
                'quantity' => $quantity,
                'total_price' => $totalPrice
            ]);

            $bookingId = (int) $stmt->fetchColumn();

            $sql = "UPDATE events
                    SET available_tickets = available_tickets - :quantity
                    WHERE id = :event_id";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                'quantity' => $quantity,
                'event_id' => $eventId
            ]);

            if ($ownsTransaction) {
                $this->pdo->commit();
            }

            return $bookingId;

        } catch (Throwable $e) {
            if ($ownsTransaction && $this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Изменяет статус бронирования.
     *
     * При отмене возвращает билеты в доступное количество.
     * При повторной активации проверяет наличие свободных билетов.
     *
     * @param int $id Идентификатор бронирования.
     * @param string $status Новый статус бронирования.
     * @return bool Результат обновления.
     */
    public function updateStatus(int $id, string $status): bool
    {
        $allowedStatuses = ['pending', 'confirmed', 'cancelled'];

        if (!in_array($status, $allowedStatuses, true)) {
            return false;
        }

        $this->pdo->beginTransaction();

        try {
            $sql = "SELECT * FROM bookings
                    WHERE id = :id
                    FOR UPDATE";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['id' => $id]);

            $booking = $stmt->fetch();

            if (!$booking) {
                $this->pdo->rollBack();
                return false;
            }

            $oldStatus = $booking['status'];

            if ($oldStatus === $status) {
                $this->pdo->commit();
                return true;
            }

            // При повторной активации проверяем доступность билетов.
            if ($oldStatus === 'cancelled' && $status !== 'cancelled') {
                $sql = "SELECT available_tickets
                        FROM events
                        WHERE id = :event_id
                        FOR UPDATE";

                $stmt = $this->pdo->prepare($sql);
                $stmt->execute(['event_id' => $booking['event_id']]);

                $event = $stmt->fetch();

                if (
                    !$event ||
                    (int) $event['available_tickets'] < (int) $booking['quantity']
                ) {
                    throw new Exception('Недостаточно доступных билетов.');
                }

                $sql = "UPDATE events
                        SET available_tickets = available_tickets - :quantity
                        WHERE id = :event_id";

                $stmt = $this->pdo->prepare($sql);

                $stmt->execute([
                    'quantity' => $booking['quantity'],
                    'event_id' => $booking['event_id']
                ]);
            }

            // При отмене возвращаем билеты.
            if ($oldStatus !== 'cancelled' && $status === 'cancelled') {
                $sql = "UPDATE events
                        SET available_tickets = available_tickets + :quantity
                        WHERE id = :event_id";

                $stmt = $this->pdo->prepare($sql);

                $stmt->execute([
                    'quantity' => $booking['quantity'],
                    'event_id' => $booking['event_id']
                ]);
            }

            $sql = "UPDATE bookings
                    SET status = :status
                    WHERE id = :id";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                'status' => $status,
                'id' => $id
            ]);

            $this->pdo->commit();

            return true;

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Удаляет бронирование.
     *
     * Если бронирование не было отменено,
     * возвращает билеты в доступное количество.
     *
     * @param int $id Идентификатор бронирования.
     * @return bool true, если бронирование удалено, иначе false.
     */
    public function delete(int $id): bool
    {
        $this->pdo->beginTransaction();

        try {
            $sql = "SELECT * FROM bookings
                    WHERE id = :id
                    FOR UPDATE";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['id' => $id]);

            $booking = $stmt->fetch();

            if (!$booking) {
                $this->pdo->rollBack();
                return false;
            }

            // Возвращаем билеты, если бронирование ещё активно.
            if ($booking['status'] !== 'cancelled') {
                $sql = "UPDATE events
                        SET available_tickets = available_tickets + :quantity
                        WHERE id = :event_id";

                $stmt = $this->pdo->prepare($sql);

                $stmt->execute([
                    'quantity' => $booking['quantity'],
                    'event_id' => $booking['event_id']
                ]);
            }

            $sql = "DELETE FROM bookings WHERE id = :id";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['id' => $id]);

            $this->pdo->commit();

            return true;

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }
}




