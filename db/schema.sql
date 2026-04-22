CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  verification_token VARCHAR(128) DEFAULT NULL,
  verified_at DATETIME DEFAULT NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  INDEX idx_verification_token (verification_token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lessons (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  position INT UNSIGNED NOT NULL,
  title VARCHAR(255) NOT NULL,
  short_description VARCHAR(500) NOT NULL,
  content TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_lessons_position (position)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lesson_progress (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  lesson_id INT UNSIGNED NOT NULL,
  completed_at DATETIME NOT NULL,
  UNIQUE KEY uniq_user_lesson (user_id, lesson_id),
  CONSTRAINT fk_lesson_progress_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_lesson_progress_lesson FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO lessons (position, title, short_description, content)
VALUES
  (
    1,
    'Урок 1. Базовые понятия крипторынка',
    'Разберём базовые термины: спот, фьючерсы, ликвидность и волатильность.',
    'В этом уроке вы узнаете:\n- Что такое спотовый и фьючерсный рынок.\n- Почему ликвидность влияет на качество входа в позицию.\n- Как волатильность помогает и мешает трейдеру.\n- Почему нельзя входить в рынок без плана риска.\n\nПрактика:\n1) Откройте график BTC/USDT.\n2) Найдите участок высокой и низкой волатильности.\n3) Запишите, как меняется размер свечей и объём.'
  ),
  (
    2,
    'Урок 2. Управление риском',
    'Научимся рассчитывать риск на сделку, ставить стоп-лосс и ограничивать убытки.',
    'В этом уроке вы узнаете:\n- Что такое риск на сделку (1–2% от депозита).\n- Как рассчитывать объём позиции от стоп-лосса.\n- Почему серия убытков — нормальна и как переживать её без слива депозита.\n\nПрактика:\n1) Выберите депозит (например, 1000 USDT).\n2) Установите риск 1%.\n3) Посчитайте максимальный допустимый убыток на сделку.'
  ),
  (
    3,
    'Урок 3. Подключение торгового бота',
    'Подключим API-ключи безопасно и протестируем стратегию на малом объёме.',
    'В этом уроке вы узнаете:\n- Как создать API-ключи на бирже.\n- Какие права включать, а какие отключать.\n- Почему вывод средств по API нужно всегда запрещать.\n- Как проводить первый запуск бота в щадящем режиме.\n\nПрактика:\n1) Создайте отдельный API-ключ для бота.\n2) Проверьте, что вывод средств выключен.\n3) Запустите стратегию с минимальным объёмом.'
  ),
  (
    4,
    'Урок 4. Анализ результатов',
    'Научимся разбирать статистику бота и улучшать торговую систему.',
    'В этом уроке вы узнаете:\n- Какие метрики реально важны: win-rate, profit factor, max drawdown.\n- Почему важно вести журнал сделок.\n- Как корректировать стратегию без переоптимизации.\n\nПрактика:\n1) Выгрузите последние сделки.\n2) Найдите 3 сильные и 3 слабые стороны системы.\n3) Сформируйте план улучшения на следующую неделю.'
  )
ON DUPLICATE KEY UPDATE
  title = VALUES(title),
  short_description = VALUES(short_description),
  content = VALUES(content),
  updated_at = CURRENT_TIMESTAMP;
