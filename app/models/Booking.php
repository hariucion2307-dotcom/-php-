<?php
declare(strict_types=1);
/**
 * Создаёт, выводит и отменяет бронирования билетов.
 */
final class Booking
{
    /**
     * Создаёт модель бронирований для работы с PostgreSQL.
     *
     * @param PDO $pdo Активное соединение с базой данных.
     */
    public function __construct(private PDO $pdo)
    {
    }
    /**
     * Резервирует билеты и атомарно уменьшает их остаток для мероприятия.
     *
     * @param int $userId Идентификатор пользователя, оформляющего бронирование.
     * @param int $eventId Идентификатор мероприятия.
     * @param int $quantity Запрошенное количество билетов.
     * @return void
     * @throws DomainException Если мероприятие недоступно или билетов недостаточно.
     */
    public function create(int $userId, int $eventId, int $quantity): void
    {
        if ($quantity < 1 || $quantity > 20) {
            throw new DomainException('За один раз можно забронировать от 1 до 20 билетов.');
        }
        $this->pdo->beginTransaction();
        try {
            $eventStatement = $this->pdo->prepare(
                'SELECT price, available_tickets
                 FROM events
                 WHERE id = :id AND event_date >= CURRENT_TIMESTAMP
                 FOR UPDATE'
            );
            $eventStatement->execute(['id' => $eventId]);
            $event = $eventStatement->fetch();

            if ($event === false) {
                throw new DomainException('Мероприятие не найдено или оно уже прошло.');
            }
            if ((int) $event['available_tickets'] < $quantity) {
                throw new DomainException('Недостаточно свободных билетов для этого заказа.');
            }
            $inventoryStatement = $this->pdo->prepare(
                'UPDATE events SET available_tickets = available_tickets - :quantity WHERE id = :id'
            );
            $inventoryStatement->execute(['id' => $eventId, 'quantity' => $quantity]);

            $bookingStatement = $this->pdo->prepare(
                "INSERT INTO bookings (user_id, event_id, quantity, total_price, status)
                 VALUES (:user_id, :event_id, :quantity, :total_price, 'confirmed')"
            );
            $bookingStatement->execute(['user_id' => $userId, 'event_id' => $eventId, 'quantity' => $quantity, 'total_price' => number_format((float) $event['price'] * $quantity, 2, '.', ''),]);
            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }
    /**
     * Возвращает бронирования одного пользователя.
     *
     * @param int $userId Идентификатор учётной записи.
     * @return list<array<string,mixed>> Бронирования пользователя от новых к старым.
     */
    public function forUser(int $userId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT b.*, e.title, e.event_date, e.location
             FROM bookings b
             JOIN events e ON e.id = b.event_id
             WHERE b.user_id = :user_id
             ORDER BY b.booking_date DESC'
        );
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }
    /**
     * Возвращает все бронирования с данными мероприятий и пользователей.
     *
     * @return list<array<string,mixed>> Все бронирования от новых к старым.
     */
    public function all(): array
    {
        return $this->pdo->query(
            'SELECT b.*, e.title, e.event_date, u.name AS user_name, u.email AS user_email
             FROM bookings b
             JOIN events e ON e.id = b.event_id
             JOIN users u ON u.id = b.user_id
             ORDER BY b.booking_date DESC'
        )->fetchAll();
    }
    /**
     * Отменяет подтверждённое бронирование и возвращает билеты в остаток.
     *
     * @param int $bookingId Идентификатор бронирования.
     * @param int|null $ownerId Идентификатор владельца или null при отмене администратором.
     * @return void
     * @throws DomainException Если бронирование не найдено или уже отменено.
     */
    public function cancel(int $bookingId, ?int $ownerId = null): void
    {
        $this->pdo->beginTransaction();
        try {
            $sql = 'SELECT id, event_id, quantity, status FROM bookings WHERE id = :id';
            $parameters = ['id' => $bookingId];
            if ($ownerId !== null) {
                $sql .= ' AND user_id = :owner_id';
                $parameters['owner_id'] = $ownerId;
            }
            $statement = $this->pdo->prepare($sql . ' FOR UPDATE');
            $statement->execute($parameters);
            $booking = $statement->fetch();

            if ($booking === false || $booking['status'] !== 'confirmed') {
                throw new DomainException('Активное бронирование не найдено.');
            }
            $eventStatement = $this->pdo->prepare(
                'UPDATE events
                 SET available_tickets = LEAST(capacity, available_tickets + :quantity)
                 WHERE id = :event_id'
            );
            $eventStatement->execute([
                'event_id' => $booking['event_id'],
                'quantity' => $booking['quantity'],
            ]);
            $cancelStatement = $this->pdo->prepare(
                "UPDATE bookings SET status = 'cancelled' WHERE id = :id"
            );
            $cancelStatement->execute(['id' => $bookingId]);
            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }
}
