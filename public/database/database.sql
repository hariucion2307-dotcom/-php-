
-- =====================================================
-- EVENTORA
-- База данных приложения для управления мероприятиями
-- СУБД: PostgreSQL
-- ВНИМАНИЕ: скрипт полностью удаляет существующие таблицы и данные.
-- Запускать только в новой/пустой базе данных.
-- =====================================================


-- =====================================================
-- 1. Удаление старых таблиц и представлений
-- =====================================================

DROP VIEW IF EXISTS booking_details CASCADE;
DROP VIEW IF EXISTS event_details CASCADE;

DROP TABLE IF EXISTS tickets CASCADE;
DROP TABLE IF EXISTS bookings CASCADE;
DROP TABLE IF EXISTS events CASCADE;
DROP TABLE IF EXISTS categories CASCADE;
DROP TABLE IF EXISTS users CASCADE;


-- =====================================================
-- 2. Таблица пользователей
-- =====================================================

CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(200) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT users_role_check
        CHECK (role IN ('user', 'organizer', 'admin'))
);


-- =====================================================
-- 3. Таблица категорий
-- =====================================================

CREATE TABLE categories (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT
);


-- =====================================================
-- 4. Таблица мероприятий
-- =====================================================

CREATE TABLE events (
    id SERIAL PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    event_date TIMESTAMP NOT NULL,
    location VARCHAR(200) NOT NULL,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0,
    available_tickets INT NOT NULL,
    image VARCHAR(255),

    category_id INT NOT NULL,
    organizer_id INT NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT events_price_check
        CHECK (price >= 0),

    CONSTRAINT events_tickets_check
        CHECK (available_tickets >= 0),

    CONSTRAINT events_category_fk
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE RESTRICT,

    CONSTRAINT events_organizer_fk
        FOREIGN KEY (organizer_id)
        REFERENCES users(id)
        ON DELETE RESTRICT
);


-- =====================================================
-- 5. Таблица бронирований
-- =====================================================

CREATE TABLE bookings (
    id SERIAL PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    quantity INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,

    status VARCHAR(20) NOT NULL DEFAULT 'pending',

    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT bookings_quantity_check
        CHECK (quantity > 0),

    CONSTRAINT bookings_price_check
        CHECK (total_price >= 0),

    CONSTRAINT bookings_status_check
        CHECK (status IN ('pending', 'confirmed', 'cancelled')),

    CONSTRAINT bookings_user_fk
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    CONSTRAINT bookings_event_fk
        FOREIGN KEY (event_id)
        REFERENCES events(id)
        ON DELETE RESTRICT
);


-- =====================================================
-- 6. Таблица билетов
-- =====================================================

CREATE TABLE tickets (
    id SERIAL PRIMARY KEY,
    booking_id INT NOT NULL,
    ticket_code VARCHAR(100) UNIQUE NOT NULL,

    status VARCHAR(20) NOT NULL DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT tickets_status_check
        CHECK (status IN ('active', 'used', 'cancelled')),

    CONSTRAINT tickets_booking_fk
        FOREIGN KEY (booking_id)
        REFERENCES bookings(id)
        ON DELETE CASCADE
);


-- =====================================================
-- 7. Индексы
-- =====================================================

CREATE INDEX idx_events_category
    ON events(category_id);

CREATE INDEX idx_events_organizer
    ON events(organizer_id);

CREATE INDEX idx_events_date
    ON events(event_date);

CREATE INDEX idx_bookings_user
    ON bookings(user_id);

CREATE INDEX idx_bookings_event
    ON bookings(event_id);

CREATE INDEX idx_tickets_booking
    ON tickets(booking_id);


-- =====================================================
-- 8. Начальные пользователи
-- Пароли ниже соответствуют паролю: Eventora2026!
-- Хеш создан для password_verify()
-- =====================================================

INSERT INTO users (name, email, password, role)
VALUES
(
    'Иван Петров',
    'ivan@gmail.com',
    '$2y$12$riZaHePCaG8ozO9ud0clReIJi0m3rQ79oTpAyR/nTi82/CLE.A6cW',
    'user'
),
(
    'Ирина Смирнова',
    'irina@gmail.com',
    '$2y$12$/lSKI/grY71J38/t6Zclb.6/YVKQp4GyVmMV6UF4XanXbyVo1r0h2',
    'organizer'
),
(
    'Администратор',
    'admin@eventora.md',
    '$2y$12$booZ07/tWyJ1k24SXP6XV.xtOqGZKD1lNQXuHoq9zkIL/3jj1PQju',
    'admin'
);


-- =====================================================
-- 9. Начальные категории
-- =====================================================

INSERT INTO categories (name, description)
VALUES
('Концерты', 'Музыкальные концерты и выступления'),
('Спорт', 'Спортивные мероприятия и соревнования'),
('Образование', 'Семинары и конференции'),
('Фестивали', 'Фестивали и городские праздники'),
('Театр', 'Театральные постановки и спектакли');


-- =====================================================
-- 10. Начальные мероприятия
-- =====================================================

INSERT INTO events (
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
    'Вечер живой музыки',
    'Незабываемый вечер с живой музыкой.',
    '2026-12-15 19:00:00',
    'Кишинёв, Arena',
    250.00,
    98,
    'https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=1200&q=80',
    1,
    2
),
(
    'Футбольный турнир',
    'Городской футбольный турнир.',
    '2026-12-20 15:00:00',
    'Кишинёв, стадион',
    100.00,
    199,
    'https://images.unsplash.com/photo-1579952363873-27f3bade9f55?auto=format&fit=crop&w=1200&q=80',
    2,
    2
),
(
    'IT Conference Moldova',
    'Конференция о современных технологиях.',
    '2027-01-10 10:00:00',
    'Кишинёв, Digital Park',
    150.00,
    148,
    'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80',
    3,
    2
),
(
    'Фестиваль музыки',
    'Большой музыкальный фестиваль.',
    '2027-01-20 18:00:00',
    'Кишинёв, центр города',
    300.00,
    297,
    'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1200&q=80',
    4,
    2
),
(
    'Театральный вечер',
    'Вечер театрального искусства.',
    '2027-02-05 19:00:00',
    'Кишинёв, Национальный театр',
    180.00,
    80,
    'https://images.unsplash.com/photo-1507676184212-d03ab07a01bf?auto=format&fit=crop&w=1200&q=80',
    5,
    2
);


-- =====================================================
-- 11. Начальные бронирования
-- =====================================================

INSERT INTO bookings (
    user_id,
    event_id,
    quantity,
    total_price,
    status
)
VALUES
(1, 1, 2, 500.00, 'confirmed'),
(1, 2, 1, 100.00, 'pending'),
(1, 3, 2, 300.00, 'confirmed'),
(1, 4, 3, 900.00, 'pending');


-- =====================================================
-- 12. Начальные билеты
-- =====================================================

INSERT INTO tickets (booking_id, ticket_code, status)
VALUES
(1, 'EVT-2026-0001', 'active'),
(1, 'EVT-2026-0002', 'active'),
(2, 'EVT-2026-0003', 'active'),
(3, 'EVT-2026-0004', 'active'),
(3, 'EVT-2026-0005', 'active'),
(4, 'EVT-2026-0006', 'active'),
(4, 'EVT-2026-0007', 'active'),
(4, 'EVT-2026-0008', 'active');


-- =====================================================
-- 13. Представление мероприятий
-- =====================================================

CREATE VIEW event_details AS
SELECT
    e.id,
    e.title,
    e.description,
    e.event_date,
    e.location,
    e.price,
    e.available_tickets,
    e.image,
    c.name AS category,
    u.name AS organizer
FROM events e
JOIN categories c
    ON e.category_id = c.id
JOIN users u
    ON e.organizer_id = u.id;


-- =====================================================
-- 14. Представление бронирований
-- =====================================================

CREATE VIEW booking_details AS
SELECT
    b.id,
    u.name AS customer,
    e.title AS event,
    b.quantity,
    b.total_price,
    b.status,
    b.booking_date
FROM bookings b
JOIN users u
    ON b.user_id = u.id
JOIN events e
    ON b.event_id = e.id;


-- =====================================================
-- 15. Проверка данных
-- =====================================================

SELECT * FROM users;

SELECT * FROM categories;

SELECT * FROM events;

SELECT * FROM bookings;

SELECT * FROM tickets;


-- =====================================================
-- 16. Проверка представлений
-- =====================================================

SELECT * FROM event_details;

SELECT * FROM booking_details;


-- =====================================================
-- 17. Проверка внешних ключей
-- =====================================================

SELECT
    tc.table_name,
    kcu.column_name,
    ccu.table_name AS foreign_table,
    ccu.column_name AS foreign_column
FROM information_schema.table_constraints AS tc
JOIN information_schema.key_column_usage AS kcu
    ON tc.constraint_name = kcu.constraint_name
    AND tc.constraint_schema = kcu.constraint_schema
JOIN information_schema.constraint_column_usage AS ccu
    ON ccu.constraint_name = tc.constraint_name
    AND ccu.constraint_schema = tc.constraint_schema
WHERE tc.constraint_type = 'FOREIGN KEY'
AND tc.table_schema = 'public'
ORDER BY tc.table_name;


-- =====================================================
-- 18. Проверка структуры таблиц
-- =====================================================

SELECT
    table_name,
    column_name,
    data_type,
    is_nullable,
    column_default
FROM information_schema.columns
WHERE table_schema = 'public'
AND table_name IN (
    'users',
    'categories',
    'events',
    'bookings',
    'tickets'
)
ORDER BY table_name, ordinal_position;


-- =====================================================
-- Конец SQL-скрипта Eventora
-- =====================================================
