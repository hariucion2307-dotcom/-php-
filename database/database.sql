CREATE TABLE IF NOT EXISTS users (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL DEFAULT 'user' CHECK (role IN ('user', 'admin')),
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS password_reset_tokens (
    user_id INT PRIMARY KEY REFERENCES users(id) ON DELETE CASCADE,
    token_hash CHAR(64) NOT NULL UNIQUE,
    expires_at TIMESTAMPTZ NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS password_reset_tokens_expiry_idx  ON password_reset_tokens (expires_at);
CREATE TABLE IF NOT EXISTS events (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    title VARCHAR(140) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    event_date TIMESTAMPTZ NOT NULL,
    location VARCHAR(180) NOT NULL,
    category VARCHAR(32) NOT NULL CHECK (
        category IN ('Музыка', 'Образование', 'Искусство', 'Спорт', 'Технологии')
    ),
    price NUMERIC(10, 2) NOT NULL CHECK (price >= 0),
    capacity INTEGER NOT NULL CHECK (capacity BETWEEN 1 AND 50000),
    available_tickets INTEGER NOT NULL CHECK (
        available_tickets >= 0 AND available_tickets <= capacity
    ),
    accessible BOOLEAN NOT NULL DEFAULT FALSE,
    organizer_id INT REFERENCES users(id) ON DELETE SET NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (title)
);
CREATE INDEX IF NOT EXISTS events_date_idx ON events (event_date);
CREATE INDEX IF NOT EXISTS events_category_idx ON events (category);
CREATE TABLE IF NOT EXISTS bookings (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    user_id INT NOT NULL REFERENCES users(id) ON DELETE RESTRICT,
    event_id INT NOT NULL REFERENCES events(id) ON DELETE RESTRICT,
    quantity INTEGER NOT NULL CHECK (quantity BETWEEN 1 AND 20),
    total_price NUMERIC(12, 2) NOT NULL CHECK (total_price >= 0),
    status VARCHAR(12) NOT NULL DEFAULT 'confirmed'
        CHECK (status IN ('confirmed', 'cancelled')),
    booking_date TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS bookings_user_date_idx ON bookings (user_id, booking_date DESC);
CREATE INDEX IF NOT EXISTS bookings_event_status_idx ON bookings (event_id, status);
INSERT INTO events
    (title, description, event_date, location, category, price, capacity, available_tickets, accessible)
VALUES
    (
        'Вечер живой музыки',
        'Камерный концерт местных исполнителей: авторские песни, джазовые импровизации и уютная атмосфера.',
        CURRENT_TIMESTAMP + INTERVAL '10 days',
        'Кишинёв, Artcor',
        'Музыка',
        180.00,
        120,
        120,
        TRUE
    ),
    (
        'Технологии будущего',
        'Открытая конференция о веб-разработке, искусственном интеллекте и цифровых продуктах.',
        CURRENT_TIMESTAMP + INTERVAL '18 days',
        'Кишинёв, Tekwill',
        'Технологии',
        250.00,
        200,
        200,
        TRUE
    ),
    (
        'Мастерская современной живописи',
        'Практическое занятие для начинающих: композиция, цвет и создание собственной картины.',
        CURRENT_TIMESTAMP + INTERVAL '25 days',
        'Кишинёв, Casa Zemstvei',
        'Искусство',
        320.00,
        24,
        24,
        FALSE
    ),
    (
        'Городской забег',
        'Дружеский забег на 5 километров с разминкой, музыкой и поддержкой волонтёров.',
        CURRENT_TIMESTAMP + INTERVAL '35 days',
        'Кишинёв, Долина роз',
        'Спорт',
        100.00,
        300,
        300,
        TRUE
    ),
    (
        'Практикум по публичным выступлениям',
        'Упражнения и обратная связь помогут уверенно выступать перед аудиторией.',
        CURRENT_TIMESTAMP + INTERVAL '42 days',
        'Кишинёв, Mediacor',
        'Образование',
        150.00,
        35,
        35,
        TRUE
    ),
    (
        'Фестиваль независимого кино',
        'Подборка короткометражных фильмов молодых режиссёров и обсуждение после показа.',
        CURRENT_TIMESTAMP + INTERVAL '50 days',
        'Кишинёв, Odeon',
        'Искусство',
        90.00,
        80,
        80,
        TRUE
    )
ON CONFLICT (title) DO NOTHING;
