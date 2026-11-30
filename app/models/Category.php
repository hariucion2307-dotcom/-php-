
<?php

/**
 * Модель Category.
 *
 * Отвечает за получение, создание, редактирование
 * и удаление категорий мероприятий.
 *
 * @package Eventora
 */
class Category
{
    /**
     * Подключение к базе данных.
     *
     * @var PDO
     */
    private PDO $pdo;

    /**
     * Конструктор модели Category.
     *
     * @param PDO $pdo Подключение к базе данных.
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Получает все категории.
     *
     * @return array Список категорий.
     */
    public function getAll(): array
    {
        $sql = "SELECT * FROM categories ORDER BY name ASC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    /**
     * Получает категорию по идентификатору.
     *
     * @param int $id Идентификатор категории.
     * @return array|false Данные категории или false, если она не найдена.
     */
    public function getById(int $id): array|false
    {
        $sql = "SELECT * FROM categories WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Проверяет и подготавливает название категории.
     *
     * @param array $data Данные категории.
     * @return string Проверенное название.
     * @throws InvalidArgumentException Если название некорректно.
     */
    private function validateName(array $data): string
    {
        $name = trim($data['name'] ?? '');

        if ($name === '') {
            throw new InvalidArgumentException('Введите название категории.');
        }

        if (utf8Length($name) > 100) {
            throw new InvalidArgumentException(
                'Название категории не должно превышать 100 символов.'
            );
        }

        return $name;
    }

    /**
     * Создаёт новую категорию.
     *
     * @param array $data Данные категории.
     * @return int Идентификатор созданной категории.
     * @throws InvalidArgumentException Если название некорректно.
     */
    public function create(array $data): int
    {
        $name = $this->validateName($data);

        $sql = "INSERT INTO categories (name, description)
                VALUES (:name, :description)
                RETURNING id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'name' => $name,
            'description' => trim($data['description'] ?? '') ?: null
        ]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Редактирует категорию.
     *
     * @param int $id Идентификатор категории.
     * @param array $data Новые данные категории.
     * @return bool Результат обновления.
     * @throws InvalidArgumentException Если название некорректно.
     */
    public function update(int $id, array $data): bool
    {
        $name = $this->validateName($data);

        $sql = "UPDATE categories
                SET name = :name,
                    description = :description
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'name' => $name,
            'description' => trim($data['description'] ?? '') ?: null,
            'id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Удаляет категорию.
     *
     * @param int $id Идентификатор категории.
     * @return bool true, если категория удалена, иначе false.
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM categories WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}


