
<?php

/**
 * Контроллер BookingController.
 *
 * Отвечает за создание и управление бронированиями.
 */
class BookingController
{
    /**
     * Подключение к базе данных.
     *
     * @var PDO
     */
    private PDO $pdo;

    /**
     * Модель бронирований.
     *
     * @var Booking
     */
    private Booking $bookingModel;

    /**
     * Модель билетов.
     *
     * @var Ticket
     */
    private Ticket $ticketModel;

    /**
     * Конструктор контроллера.
     *
     * @param PDO $pdo Подключение к базе данных.
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->bookingModel = new Booking($pdo);
        $this->ticketModel = new Ticket($pdo);
    }

    /**
     * Получает бронирования пользователя.
     *
     * @param int $userId Идентификатор пользователя.
     * @return array Список бронирований.
     */
    public function index(int $userId): array
    {
        return $this->bookingModel->getByUserId($userId);
    }

    /**
     * Создаёт новое бронирование и связанные билеты.
     *
     * @param array $data Данные бронирования.
     * @return array Результат операции.
     */
    public function create(array $data): array
    {
        $userId = (int) ($data['user_id'] ?? 0);
        $eventId = (int) ($data['event_id'] ?? 0);
        $quantity = filter_var(
            $data['quantity'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($userId < 1 || $eventId < 1) {
            return [
                'success' => false,
                'message' => 'Некорректные данные бронирования.'
            ];
        }

        if ($quantity === false || $quantity < 1 || $quantity > 10) {
            return [
                'success' => false,
                'message' => 'Можно заказать от 1 до 10 билетов.'
            ];
        }

        try {
            $this->pdo->beginTransaction();

            $bookingId = $this->bookingModel->create([
                'user_id' => $userId,
                'event_id' => $eventId,
                'quantity' => $quantity
            ]);

            $ticketCodes = $this->ticketModel->create(
                $bookingId,
                $quantity
            );

            $this->pdo->commit();

            return [
                'success' => true,
                'message' => 'Бронирование успешно создано.',
                'booking_id' => $bookingId,
                'tickets' => $ticketCodes
            ];

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            error_log('Booking creation error: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Не удалось выполнить бронирование.'
            ];
        }
    }

    /**
     * Получает информацию о бронировании.
     *
     * @param int $bookingId Идентификатор бронирования.
     * @param int $userId Идентификатор пользователя.
     * @return array|false Данные бронирования или false.
     */
    public function show(int $bookingId, int $userId): array|false
    {
        $booking = $this->bookingModel->getById($bookingId);

        if (!$booking || (int) $booking['user_id'] !== $userId) {
            return false;
        }

        return $booking;
    }

    /**
     * Получает билеты конкретного бронирования.
     *
     * @param int $bookingId Идентификатор бронирования.
     * @param int $userId Идентификатор пользователя.
     * @return array Список билетов.
     */
    public function getTickets(int $bookingId, int $userId): array
    {
        $booking = $this->show($bookingId, $userId);

        if (!$booking) {
            return [];
        }

        return $this->ticketModel->getByBookingId($bookingId);
    }

    /**
     * Отменяет бронирование.
     *
     * @param int $bookingId Идентификатор бронирования.
     * @param int $userId Идентификатор пользователя.
     * @return bool Результат отмены.
     */
    public function cancel(int $bookingId, int $userId): bool
    {
        $booking = $this->show($bookingId, $userId);

        if (!$booking || $booking['status'] === 'cancelled') {
            return false;
        }

        if ($booking['status'] !== 'pending') {
            return false;
        }

        return $this->bookingModel->updateStatus(
            $bookingId,
            'cancelled'
        );
    }
}

