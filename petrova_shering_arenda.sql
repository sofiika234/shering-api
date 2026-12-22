-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: localhost:3306
-- Время создания: Дек 22 2026 г., 12:25
-- Версия сервера: 11.8.9-MariaDB-ubu2604
-- Версия PHP: 8.5.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `petrova_shering_arenda`
--

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `parent_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`) VALUES
(1, 'Инструменты', 'tools', NULL),
(2, 'Электроника', 'electronics', NULL),
(3, 'Спорт', 'sports', NULL),
(4, 'Для дома', 'household', NULL),
(5, 'Велосипеды', 'bicycles', NULL),
(6, 'Туризм и отдых', 'tourism', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `condition` varchar(50) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'moderation',
  `created_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Дамп данных таблицы `items`
--

INSERT INTO `items` (`id`, `owner_id`, `category_id`, `title`, `condition`, `quantity`, `price`, `description`, `photo_path`, `status`, `created_at`) VALUES
(1, 3, 5, 'Велосипед горный', 'good', 2, 500.00, 'Горный велосипед, 21 скорость, отличное состояние', '', 'published', 1797503244),
(2, 3, 1, 'Дрель ударная Makita', 'good', 1, 350.00, 'Мощная дрель для ремонта, в комплекте 2 сверла', NULL, 'published', 1797509673),
(3, 3, 1, 'Набор гаечных ключей', 'new', 1, 200.00, 'Полный набор ключей 8-24 мм в чехле', NULL, 'published', 1797509673),
(4, 3, 2, 'Фотоаппарат Canon EOS', 'good', 1, 1200.00, 'Зеркальный фотоаппарат с объективом 18-55', NULL, 'published', 1797509673),
(5, 3, 3, 'Палатка 4-местная', 'new', 2, 450.00, 'Туристическая палатка, водостойкая, с тентом', NULL, 'published', 1797509673),
(6, 3, 5, 'Самокат городской', 'good', 3, 300.00, 'Складной самокат для взрослых', NULL, 'published', 1797509673),
(7, 3, 6, 'Гитара акустическая', 'good', 1, 400.00, 'Акустическая гитара, в хорошем состоянии, с чехлом', NULL, 'moderation', 1797604106);

-- --------------------------------------------------------

--
-- Структура таблицы `rentals`
--

CREATE TABLE `rentals` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `status` varchar(20) NOT NULL DEFAULT 'new',
  `created_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Дамп данных таблицы `rentals`
--

INSERT INTO `rentals` (`id`, `user_id`, `item_id`, `from_date`, `to_date`, `quantity`, `status`, `created_at`) VALUES
(3, 1, 2, '2026-12-26', '2026-12-28', 1, 'confirmed', 1797509787),
(4, 1, 4, '2027-01-05', '2027-01-10', 2, 'confirmed', 1797509787),
(5, 3, 3, '2026-12-22', '2026-12-24', 1, 'completed', 1797509787),
(6, 3, 5, '2027-01-15', '2027-01-18', 1, 'cancelled', 1797509787),
(7, 1, 2, '2027-01-10', '2027-01-15', 1, 'new', 1797604861);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(150) NOT NULL,
  `last_name` varchar(150) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `document_number` varchar(10) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `auth_key` varchar(32) NOT NULL,
  `access_token` varchar(255) DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user',
  `is_blocked` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `phone`, `document_number`, `password_hash`, `auth_key`, `access_token`, `role`, `is_blocked`, `created_at`) VALUES
(1, 'Иван', 'Петров', '+79991234567', '1234567890', '$2y$13$JltUGG4zMi/5kD9rVUYao.YnfTJ/bz1usbxLpgRSGVICuFWj6.pue', 'WZ2DEj4ufkvCKTq8d3Bxv7m_24XD6Wvv', 'Kn29Q2GhSQqwiSJ3vUb3HT2PuJ2C_Wy3', 'user', 0, 1797500060),
(2, 'Админ', 'Системы', '+79990000001', '9999999999', '$2y$13$8bXg1VJ8Y1t5r5t5r5t5r.6J6J6J6J6J6J6J6J6J6J6J6J6J6J6J6', 'admin_auth_key_1234567890abcdef', NULL, 'admin', 0, 1797500480),
(3, 'Админ2', 'Тест', '+79990000002', '8888888888', '$2y$13$0Nw6VB/PCEqYdIjXaJn7o.DQdWeXxUykBzpSOXFdJvN1h0k.bFq5.', 'sFDsIZWbBGm7u9ZAeo2AM5ZW-Ng5KtY-', 'atiZMP_paGSElhzMdsRQALX1WSB1RVJo', 'admin', 0, 1797500643),
(4, 'Тест', 'Пароль', '+79995550001', '5555555555', '$2y$13$4MChDUp7jWILF1F.VnKMNOS2LKJoL2OrwqdG02QJ30O0mqe47TNO.', 'QBNhil0x055PKdz2A6RFDKxh_9E9CT1E', NULL, 'user', 0, 1797504662),
(5, 'Марк', 'Федоров', '+79991234556', '1234567856', '$2y$13$iShvFORrFbMLLTkbiuBkluCzNQXPcrO9k18Pm.nBr7BmCaLPYA5/W', 'VbFcRFY-eCYdPubmeCx5CRk1t1sX32tV', NULL, 'user', 0, 1797510958);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Индексы таблицы `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `owner_id` (`owner_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Индексы таблицы `rentals`
--
ALTER TABLE `rentals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD UNIQUE KEY `document_number` (`document_number`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `rentals`
--
ALTER TABLE `rentals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `items_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Ограничения внешнего ключа таблицы `rentals`
--
ALTER TABLE `rentals`
  ADD CONSTRAINT `rentals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rentals_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
