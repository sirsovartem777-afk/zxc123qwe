-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Апр 29 2026 г., 07:50
-- Версия сервера: 8.0.29-0ubuntu0.20.04.3
-- Версия PHP: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `rkjemysd_m1`
--

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id_cat` int NOT NULL,
  `category` varchar(60) CHARACTER SET utf8mb3 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id_cat`, `category`) VALUES
(1, 'Молочные продукты'),
(2, 'Хлебобулочные изделия'),
(3, 'Кондитерские изделия');

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `id_order` int NOT NULL,
  `id_user` int NOT NULL,
  `id_tovar` int NOT NULL,
  `quantity` int NOT NULL,
  `cost` float NOT NULL,
  `datatime` datetime NOT NULL,
  `status` enum('Новый','Подтвержден','Отменен','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `id_order`, `id_user`, `id_tovar`, `quantity`, `cost`, `datatime`, `status`) VALUES
(7, 1776397198, 10, 1, 1, 67, '2026-04-17 03:39:58', 'Новый'),
(9, 1776398514, 9, 3, 1, 1000000, '2026-04-17 04:01:54', 'Новый');

-- --------------------------------------------------------

--
-- Структура таблицы `tovars`
--

CREATE TABLE `tovars` (
  `id` int NOT NULL,
  `name` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8_general_ci NOT NULL,
  `cena` float NOT NULL,
  `kol` int NOT NULL,
  `srok` date NOT NULL,
  `id_cat` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `tovars`
--

INSERT INTO `tovars` (`id`, `name`, `cena`, `kol`, `srok`, `id_cat`) VALUES
(1, 'молоко', 67, 40, '2020-08-20', 1),
(2, 'хлеб', 25, 50, '2020-10-20', 2),
(3, 'конфеты', 1000000, 10, '2020-09-20', 3);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `login` varchar(255) NOT NULL,
  `hash` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id_user`, `login`, `hash`, `name`) VALUES
(3, 'user', '$2y$10$5FPN3q9vv.Sjg8kg8Z0QGuHW1n/xokxNHeUNQFLwD0Cx2lLPDEIga', 'Пользователь'),
(4, 'artem', '$2y$10$eycQRafPxWCeVbBgOpXzLuoaTcXwGeJrkAfh18ECHvU9YdKibVn6.', 'Артём'),
(5, 'rkjemysd', '$2y$10$U.tV6HyHUVVQH4EuMYGk3.yBxIDYZ/hn4IKdJIYCLMQMfgwrgpWTi', '123'),
(6, '123qwe', '$2y$10$9H1AfZ4IANkJmjxmBVaWL.CB3lVzwiweCxzXd2v/ycmiMzcNxNbCu', 'Мука'),
(7, 'artemm', '$2y$10$FWNxNzHCJrJyFG2cuWMdEOU522yP17Mjwm9wzrGrfCsJm.wV3iFhe', 'АФАФААФ'),
(9, 'admin', '$2y$10$c0ggURPe6/y1D03o1/XD6O8og.BfwmKCmLL2j13DvxP0cuIajUQDi', 'admin123'),
(10, 'mcArtem', '$2y$10$rVvYPId.EKuI/vqTjV01SOX9biVzXiRh6E3K5on6eIVLjpY/oT8PS', 'mcArtem');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id_cat`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `tovars`
--
ALTER TABLE `tovars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_cat` (`id_cat`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id_cat` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `tovars`
--
ALTER TABLE `tovars`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `tovars`
--
ALTER TABLE `tovars`
  ADD CONSTRAINT `tovars_ibfk_1` FOREIGN KEY (`id_cat`) REFERENCES `categories` (`id_cat`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
