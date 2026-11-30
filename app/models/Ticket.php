

<?php

/**
 * Модель Ticket.
 *
 * Отвечает за создание, получение, изменение
 * и удаление билетов на мероприятия.
 *
 * @package Eventora
 */
class Ticket
{
    /**
     * Подключение к базе данных.
     *
     * @var PDO
     */
    private PDO $pdo;

    /**
     * Конструктор модели Ticket.
     *
     * @param PDO $pdo Подключение к базе данных.
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Получает все билеты с информацией о владельцах и мероприятиях.
     *
     * @return array Список билетов.
     */
    public function getAll(): array
    {
        $sql = "SELECT tickets.*,
                       bookings.user_id,
                       bookings.event_id,
                       events.title AS event_title,
                       users.name AS user_name
                FROM tickets
                INNER JOIN bookings ON tickets.booking_id = bookings.id
                INNER JOIN events ON bookings.event_id = events.id
                INNER JOIN users ON bookings.user_id = users.id
                ORDER BY tickets.created_at DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * Получает билеты конкретного бронирования.
     *
     * @param int $bookingId Идентификатор бронирования.
     * @return array Список билетов.
     */
    public function getByBookingId(int $bookingId): array
    {
        $sql = "SELECT * FROM tickets
                WHERE booking_id = :booking_id
                ORDER BY id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['booking_id' => $bookingId]);

        return $stmt->fetchAll();
    }

    /**
     * Получает билет по уникальному коду.
     *
     * @param string $ticketCode Уникальный код билета.
     * @return array|false Данные билета или false.
     */
    public function getByCode(string $ticketCode): array|false
    {
        $sql = "SELECT tickets.*,
                       bookings.user_id,
                       bookings.status AS booking_status,
                       events.title AS event_title,
                       events.event_date,
                       events.location
                FROM tickets
                INNER JOIN bookings ON tickets.booking_id = bookings.id
                INNER JOIN events ON bookings.event_id = events.id
                WHERE tickets.ticket_code = :ticket_code";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['ticket_code' => trim($ticketCode)]);

        return $stmt->fetch();
    }

    /**
     * Создаёт билеты для существующего бронирования.
     *
     * Количество билетов должно совпадать с количеством
     * мест в бронировании. Повторное создание запрещено.
     *
     * @param int $bookingId Идентификатор бронирования.
     * @param int $quantity Количество билетов.
     * @return array Массив созданных кодов билетов.
     * @throws InvalidArgumentException Если переданы некорректные данные.
     * @throws Exception Если бронирование отсутствует или билеты уже существуют.
     */
    public function create(int $bookingId, int $quantity): array
    {
        if ($bookingId < 1 || $quantity < 1) {
            throw new InvalidArgumentException(
                'Некорректные данные для создания билетов.'
            );
        }

        $ownsTransaction = !$this->pdo->inTransaction();
        if ($ownsTransaction) {
            $this->pdo->beginTransaction();
        }

        try {
            $sql = "SELECT id, quantity, status
                    FROM bookings
                    WHERE id = :booking_id
                    FOR UPDATE";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['booking_id' => $bookingId]);

            $booking = $stmt->fetch();

            if (!$booking) {
                throw new Exception('Бронирование не найдено.');
            }

            if ($booking['status'] === 'cancelled') {
                throw new Exception(
                    'Нельзя создать билеты для отменённого бронирования.'
                );
            }

            if ($quantity !== (int) $booking['quantity']) {
                throw new Exception(
                    'Количество билетов не соответствует бронированию.'
                );
            }

            $sql = "SELECT COUNT(*)
                    FROM tickets
                    WHERE booking_id = :booking_id";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['booking_id' => $bookingId]);

            if ((int) $stmt->fetchColumn() > 0) {
                throw new Exception(
                    'Билеты для этого бронирования уже существуют.'
                );
            }

            $codes = [];

            $sql = "INSERT INTO tickets
                    (booking_id, ticket_code, status)
                    VALUES
                    (:booking_id, :ticket_code, 'active')";

            $stmt = $this->pdo->prepare($sql);

            for ($i = 0; $i < $quantity; $i++) {
                $ticketCode = strtoupper(bin2hex(random_bytes(16)));

                $stmt->execute([
                    'booking_id' => $bookingId,
                    'ticket_code' => $ticketCode
                ]);

                $codes[] = $ticketCode;
            }

            if ($ownsTransaction) {
                $this->pdo->commit();
            }

            return $codes;

        } catch (Throwable $e) {
            if ($ownsTransaction && $this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Изменяет статус билета.
     *
     * Разрешённые статусы: active, used, cancelled.
     * Использованный или отменённый билет нельзя активировать повторно.
     *
     * @param int $id Идентификатор билета.
     * @param string $status Новый статус.
     * @return bool Результат обновления.
     */
    public function updateStatus(int $id, string $status): bool
    {
        $allowedStatuses = ['active', 'used', 'cancelled'];

        if (!in_array($status, $allowedStatuses, true)) {
            return false;
        }

        $this->pdo->beginTransaction();

        try {
            $sql = "SELECT status
                    FROM tickets
                    WHERE id = :id
                    FOR UPDATE";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['id' => $id]);

            $ticket = $stmt->fetch();

            if (!$ticket) {
                $this->pdo->rollBack();
                return false;
            }

            if ($ticket['status'] === $status) {
                $this->pdo->commit();
                return true;
            }

            if ($ticket['status'] !== 'active') {
                $this->pdo->rollBack();
                return false;
            }

            $sql = "UPDATE tickets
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
     * Отменяет все активные билеты бронирования.
     *
     * Используется при отмене бронирования.
     *
     * @param int $bookingId Идентификатор бронирования.
     * @return bool Результат обновления.
     */
    public function cancelByBookingId(int $bookingId): bool
    {
        $sql = "UPDATE tickets
                SET status = 'cancelled'
                WHERE booking_id = :booking_id
                  AND status = 'active'";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'booking_id' => $bookingId
        ]);
    }

    /**
     * Удаляет билет по идентификатору.
     *
     * @param int $id Идентификатор билета.
     * @return bool true, если билет удалён, иначе false.
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM tickets WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}

