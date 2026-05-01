-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 31 Ağu 2024, 15:15:33
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `blog_db`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `admin`
--

INSERT INTO `admin` (`id`, `first_name`, `last_name`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'Kağan', 'Levla', 'admin', 'kgnlevla13@gmail.com', '$2y$10$tO02aIWDZVTufcS57x.q7.psUcpn8nRQyZWq64aLQSu7klu0UiUyO', '2024-08-30 20:15:30');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `category` varchar(127) NOT NULL,
  `descriptions` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `category`
--

INSERT INTO `category` (`id`, `category`, `descriptions`, `created_at`) VALUES
(1, 'Technology', 'Software, hardware, mobile devices, internet trends, artificial intelligence, game reviews', '2024-08-29 02:18:47'),
(2, 'Health and Fitness', 'Nutrition, exercise programs, meditation, mental health, natural treatments', '2024-08-29 02:18:48'),
(3, 'Fashion and Beauty', 'Fashion trends, beauty tips, makeup, skincare, hair styles', '2024-08-29 02:18:49'),
(4, 'Food and Recipes', 'Recipes from different cuisines, cooking tips, healthy eating suggestions, restaurant reviews', '2024-08-29 02:18:50'),
(5, 'Travel', 'Travel guides, travel tips, destination reviews, cultural experiences', '2024-08-29 02:18:51'),
(6, 'Personal Development and Motivation', 'Personal development tips, motivation, career advice, time management', '2024-08-29 02:18:52'),
(7, 'Finance and Business', 'Personal finance, investment tips, entrepreneurship, business management, marketing strategies', '2024-08-29 02:18:53'),
(8, 'Education and Career', 'Education, learning strategies, career development and job search', '2024-08-30 22:07:34');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `comment`
--

CREATE TABLE `comment` (
  `comment_id` int(11) NOT NULL,
  `comment` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `crated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `comment`
--

INSERT INTO `comment` (`comment_id`, `comment`, `user_id`, `post_id`, `crated_at`) VALUES
(28, 'deneme yorum...!', 1, 20, '2024-08-28 16:10:52'),
(29, 'asdasdaasd', 15, 21, '2024-08-28 19:37:56'),
(30, 'asdasdag gdfgsd', 1, 22, '2024-08-29 14:48:38'),
(31, 'awesome...!', 15, 22, '2024-08-30 23:53:45'),
(32, 'perfect...!', 15, 24, '2024-08-30 23:54:54'),
(33, 'asdfghjklşi', 15, 19, '2024-08-30 23:55:25');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `contact`
--

INSERT INTO `contact` (`id`, `name`, `phone`, `email`, `message`, `sent_at`) VALUES
(1, 'kağan levla', '05334357913', 'kgnlevla13@gmail.com', 'hello contact...!', '2024-08-26 23:12:12'),
(38, 'luna snow', '1234567890', 'lunasnow@gmail.com', 'hello anyone...!', '2024-08-30 17:02:50');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `token`, `created_at`) VALUES
(1, 15, '570ff58451912b8323d468d54be940a4da421a5ccea26f861b700ed90ee9e27b284c2223b0436dd875806155ed87a6cee99d', '2024-08-29 14:51:45');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `post`
--

CREATE TABLE `post` (
  `post_id` int(11) NOT NULL,
  `post_title` varchar(127) NOT NULL,
  `post_text` text NOT NULL,
  `category` int(11) NOT NULL,
  `publish` int(2) NOT NULL DEFAULT 1,
  `cover_url` varchar(255) NOT NULL DEFAULT 'default.jpg',
  `crated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `author_id` int(11) NOT NULL,
  `view_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `post`
--

INSERT INTO `post` (`post_id`, `post_title`, `post_text`, `category`, `publish`, `cover_url`, `crated_at`, `author_id`, `view_count`) VALUES
(1, 'The Future of Artificial Intelligence', 'Artificial intelligence is rapidly advancing and impacting various aspects of our lives. This article explores the future role of AI in different industries.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 1, 1, 'COVER-66d22a604f5c04.24319211.jpg', '2024-01-30 21:57:59', 0, 0),
(2, 'Top Gadgets of 2024: A Review', 'Discover the most innovative gadgets of 2024 and how they are shaping the way we live and work.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 1, 1, 'COVER-66d22a696ebca1.69742994.jpg', '2024-01-30 21:57:59', 0, 0),
(3, 'Cybersecurity Trends to Watch in 2024', 'Stay ahead of the curve with the latest cybersecurity trends and how to protect your data in an increasingly digital world.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 1, 1, 'COVER-66d22a72a31b67.76714565.jpg', '2024-08-30 21:57:59', 0, 0),
(4, '10 Home Workouts to Stay Fit', 'These 10 effective home workouts will help you stay in shape without needing a gym membership.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 2, 1, 'COVER-66d22a33ac9b74.43000976.jpg', '2024-08-30 21:58:46', 0, 0),
(5, 'Healthy Eating: Tips for a Balanced Diet', 'Learn how to maintain a balanced diet with these simple yet effective healthy eating tips.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 2, 1, 'COVER-66d22a4869b3f2.43110707.jpg', '2024-08-30 21:58:46', 0, 1),
(6, 'The Benefits of Regular Meditation', 'Explore the mental and physical benefits of incorporating meditation into your daily routine.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 2, 1, 'COVER-66d22a52b651a3.69416437.jpg', '2024-08-30 21:58:46', 0, 0),
(8, 'Skincare Routine for Glowing Skin', 'Achieve radiant skin with this simple and effective skincare routine.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 3, 1, 'COVER-66d2622a6fcd66.64248787.jpg', '2024-04-30 21:59:07', 0, 3),
(9, 'Makeup Tips for a Natural Look', 'Get the perfect natural look with these essential makeup tips.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 3, 1, 'COVER-66d22a29ca52e0.90324598.jpg', '2024-05-30 21:59:07', 0, 1),
(10, 'Top 10 Destinations to Visit in 2024', 'Explore the most breathtaking travel destinations to add to your 2024 travel bucket list.', 4, 1, 'COVER-66d229f4005269.23412826.jpg', '2024-05-30 21:59:39', 0, 0),
(11, 'Travel Tips for Solo Travelers', 'Discover essential tips for having a safe and enjoyable solo travel experience.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 4, 1, 'COVER-66d229ff2cf2b5.47054320.jpg', '2024-06-30 21:59:39', 0, 0),
(12, 'The Ultimate Packing List for Travelers', 'Make sure you have everything you need for your next adventure with this comprehensive packing list.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 4, 1, 'COVER-66d22a08a69304.42522155.jpg', '2024-06-30 21:59:39', 0, 1),
(13, 'Top 5 Coffee Trends of 2024', 'Explore the latest coffee trends that are taking the world by storm in 2024.', 5, 1, 'COVER-66d229d461e307.19836181.jpg', '2024-07-30 21:59:56', 0, 0),
(14, 'Easy Recipes for Busy Weeknights', 'Prepare delicious meals quickly with these easy-to-follow recipes perfect for busy weeknights.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 5, 1, 'COVER-66d229df627168.05476702.jpg', '2024-07-30 21:59:56', 0, 0),
(15, 'The Best Wines to Pair with Dinner', 'Enhance your dining experience by pairing your meal with the perfect wine.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 5, 1, 'COVER-66d229e9b772b4.56691405.jpg', '2024-09-30 21:59:56', 0, 1),
(16, 'How to Manage Your Finances in 2024', 'Get tips on how to effectively manage your finances and secure your financial future in 2024.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 6, 1, 'COVER-66d229b0d63848.00144699.jpg', '2024-09-30 22:01:10', 0, 1),
(17, 'The Rise of Sustainable Businesses', 'Learn about the growing trend of sustainable businesses and how they are impacting the economy.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 6, 1, 'COVER-66d229bb9abf65.78762314.jpg', '2024-10-30 22:01:10', 0, 4),
(18, 'Investing Tips for Beginners', 'Start your investment journey with these beginner-friendly tips and strategies.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 6, 1, 'COVER-66d229c7363ba9.86185791.jpg', '2024-10-30 22:01:10', 0, 1),
(19, 'How to Create a Balanced Life', 'Discover practical ways to create a balanced and fulfilling lifestyle.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 7, 1, 'COVER-66d2298b2146e8.73699587.jpg', '2024-11-30 22:01:23', 0, 15);
INSERT INTO `post` (`post_id`, `post_title`, `post_text`, `category`, `publish`, `cover_url`, `crated_at`, `author_id`, `view_count`) VALUES
(20, 'Mindfulness Practices for Daily Life', 'Incorporate mindfulness into your daily routine with these simple practices.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 7, 1, 'COVER-66d22993c84371.38976287.jpg', '2024-11-30 22:01:23', 0, 12),
(21, 'The Importance of Work-Life Balance', 'Learn why maintaining a healthy work-life balance is crucial for your well-being.<div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 7, 1, 'COVER-66d229a2150a52.79689629.jpg', '2024-12-30 22:01:23', 0, 4),
(22, 'Effective Study Habits for Students', '<div><div>### **Technology: Navigating the Ever-Evolving World of Technology**</div><div><br></div><div>#### Introduction</div><div>Technology has become an integral part of our lives, shaping how we communicate, work, and entertain ourselves. From groundbreaking software innovations to the latest hardware releases, staying updated on technology trends is essential in today’s fast-paced world.</div><div><br></div><div>#### Software Trends: The Rise of AI and Machine Learning</div><div>Artificial Intelligence (AI) and Machine Learning (ML) are transforming industries across the globe. From autonomous vehicles to personalized recommendations, AI is revolutionizing how we interact with technology. Understanding these technologies can provide insights into future trends.</div><div><br></div><div>- **Example**: Tesla’s self-driving technology.</div><div>- **Photo**: Image of an AI-driven application or a machine learning model.</div><div><br></div><div>#### Hardware Innovations: The Future of Mobile Devices</div><div>Mobile devices continue to push the boundaries of what’s possible. With each new release, smartphones and tablets become more powerful, offering features that were once the stuff of science fiction.</div><div><br></div><div>- **Example**: The evolution of iPhone models.</div><div>- **Photo**: A comparison of the latest iPhone vs. previous generations.</div><div><br></div><div>#### Internet Trends: The Impact of 5G</div><div>The rollout of 5G technology is set to change the way we connect to the internet. Faster speeds and more reliable connections will open up new possibilities for mobile users and IoT devices.</div><div><br></div><div>- **Example**: How 5G is improving smart home technology.</div><div>- **Photo**: Illustration of 5G network coverage.</div><div><br></div><div>#### Artificial Intelligence: The Next Frontier in Gaming</div><div>AI isn’t just changing the way we work; it’s also transforming entertainment. Video games are now incorporating AI to create more immersive and personalized experiences.</div><div><br></div><div>- **Example**: How AI is used in popular games like *Red Dead Redemption 2*.</div><div>- **Photo**: A scene from a game with AI-driven characters.</div><div><br></div><div>#### Conclusion</div><div>Technology continues to advance at a rapid pace, making it crucial to stay informed about the latest trends. Whether it’s software, hardware, or internet technologies, understanding the current landscape can help you navigate the digital world with confidence.</div><div><br></div><div>#### Sources:</div><div>- Link to a reputable article on AI.</div><div>- Link to a detailed review of the latest iPhone.</div><div>- Link to a report on the impact of 5G.</div></div>', 8, 1, 'COVER-66d2627eb44141.89730350.png', '2024-12-30 22:01:25', 0, 165),
(23, 'The Benefits of Lifelong Learning', 'Understand the importance of lifelong learning and how it can positively impact your personal and professional growth.<br><div><br></div><div><div>Lorem ipsum odor amet, consectetuer adipiscing elit. Accumsan nec ultrices natoque hac lacinia nostra. Neque phasellus tellus dignissim magna, nascetur efficitur arcu. Massa nullam quisque potenti finibus erat nullam volutpat. Mollis sed purus vitae ipsum commodo magnis curae? Diam eget in nec eget; aliquet ultricies per sit. Cras metus quis rhoncus augue ultricies et quisque parturient. Tortor cursus arcu suspendisse volutpat nisi at aenean ante? Condimentum amet iaculis consequat ornare facilisi morbi.</div><div><br></div><div>Cubilia penatibus lacinia cubilia potenti etiam conubia pretium placerat. Dapibus curabitur eu morbi posuere magna euismod. Volutpat risus auctor erat laoreet nibh nisl euismod. Arcu massa id metus fusce mollis nibh. Diam urna ad lobortis maecenas commodo. Curabitur aptent tempor sagittis metus cursus leo pellentesque eget. Suscipit vulputate natoque dignissim ad proin sem augue. Lacus efficitur lacus curabitur malesuada litora luctus scelerisque blandit sem. Purus bibendum fusce iaculis viverra blandit. Netus torquent blandit auctor vulputate, lacus vestibulum.</div><div><br></div><div>Eleifend consequat gravida commodo curae vestibulum. Pharetra libero penatibus volutpat eget ex sagittis donec dui sapien. Laoreet leo dapibus mauris, augue feugiat phasellus gravida lacus leo. Luctus fames dapibus purus curae nec vulputate amet aenean. Natoque erat malesuada magna a dignissim ultrices, ligula posuere. Massa potenti morbi fusce fusce aliquam primis. Luctus natoque at aenean ligula purus nibh dignissim. Lorem ligula vulputate nullam quam; dictum class. Sollicitudin bibendum suscipit mus pretium nam ipsum. Donec ac finibus aptent integer ut fermentum feugiat.</div><div><br></div><div>Suscipit viverra fermentum; lacinia convallis augue himenaeos. Diam primis finibus semper massa natoque. Blandit dictum porttitor maecenas imperdiet duis habitant. Interdum nunc neque eu leo potenti semper. Est class vulputate etiam cubilia parturient fames, odio fringilla fermentum. Morbi ligula justo molestie velit dis vulputate; dictum tortor. Proin nisi lobortis scelerisque; inceptos facilisis dapibus et torquent. Tincidunt lacinia suscipit ridiculus bibendum tristique?</div><div><br></div><div>Pellentesque ultrices sollicitudin risus nec vivamus eu vivamus. Etiam taciti commodo facilisi hendrerit cursus tristique dis. Pulvinar eget vestibulum; in proin donec ridiculus ultricies. Consequat amet porttitor efficitur commodo lacus urna metus gravida lorem. Pulvinar habitasse euismod donec, iaculis congue faucibus suspendisse id lobortis. Integer mattis imperdiet phasellus ut; eros vehicula. Urna dignissim convallis imperdiet class lectus. Condimentum arcu parturient lectus, vivamus sollicitudin nulla class finibus ex.</div></div>', 8, 1, 'COVER-66d2295a00e519.18985263.jpg', '2024-08-30 22:01:27', 0, 5),
(24, 'Top Online Learning Platforms in 2024', '<div>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.&nbsp;Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.&nbsp;Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.&nbsp;Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.&nbsp;Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.<br></div>', 8, 1, 'COVER-66d229797dabd4.36088615.jpg', '2024-03-30 22:01:29', 0, 34);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `post_like`
--

CREATE TABLE `post_like` (
  `like_id` int(11) NOT NULL,
  `liked_by` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `liked_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `post_like`
--

INSERT INTO `post_like` (`like_id`, `liked_by`, `post_id`, `liked_at`) VALUES
(73, 8, 20, '2024-08-26 15:43:04'),
(87, 7, 20, '2024-08-28 16:42:37'),
(88, 8, 21, '2024-08-28 19:37:47'),
(89, 7, 22, '2024-08-29 14:48:32'),
(90, 15, 22, '2024-08-30 23:53:31'),
(91, 15, 19, '2024-08-30 23:55:30'),
(92, 15, 24, '2024-08-31 00:47:38');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `website_logo` varchar(255) DEFAULT NULL,
  `website_favicon` varchar(255) DEFAULT NULL,
  `website_title` varchar(255) DEFAULT NULL,
  `website_keyword` varchar(255) DEFAULT NULL,
  `website_description` text DEFAULT NULL,
  `website_url` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `smtp_host` varchar(255) DEFAULT NULL,
  `smtp_port` int(11) DEFAULT NULL,
  `smtp_username` varchar(255) DEFAULT NULL,
  `smtp_password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `settings`
--

INSERT INTO `settings` (`id`, `website_logo`, `website_favicon`, `website_title`, `website_keyword`, `website_description`, `website_url`, `facebook`, `instagram`, `twitter`, `smtp_host`, `smtp_port`, `smtp_username`, `smtp_password`) VALUES
(1, 'levla-logo.png', 'favicon.png', 'Levla Blog', 'qwerty Keyword', 'qwerty Description', 'https://www.lazytech.xyz/', 'https://www.facebook.com', 'https://www.instagram.com', 'https://www.twitter.com', 'smtp.office365.com', 587, 'testshoppingapp@hotmail.com', 'levlAstore7913');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `subscribers`
--

CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `subscribers`
--

INSERT INTO `subscribers` (`id`, `name`, `email`, `subscribed_at`) VALUES
(1, 'kağan buğra han levla', 'kgnlevla13@gmail.com', '2024-08-26 22:24:56'),
(2, 'john doa', 'johndoa@gmail.com', '2024-08-26 22:28:29'),
(3, 'jane doa', 'janedoa@gmail.com', '2024-08-26 22:30:52'),
(4, 'luna snow', 'lunasnow@gmail.com', '2024-08-26 22:54:44');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `users`
--

INSERT INTO `users` (`id`, `fname`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'John Doe', 'user', 'user@gmail.com', '$2y$10$tO02aIWDZVTufcS57x.q7.psUcpn8nRQyZWq64aLQSu7klu0UiUyO', '2024-08-30 20:15:08'),
(15, 'luna snow', 'lunasnow', 'lunasnow19@yandex.com', '$2y$10$7vlBVA0OsJC8az0Bwl7hxu7RlDaqxjWl1GZeceXJXwSLnf/gQxBnu', '2024-08-30 20:15:08');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `comment`
--
ALTER TABLE `comment`
  ADD PRIMARY KEY (`comment_id`);

--
-- Tablo için indeksler `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`post_id`);

--
-- Tablo için indeksler `post_like`
--
ALTER TABLE `post_like`
  ADD PRIMARY KEY (`like_id`);

--
-- Tablo için indeksler `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Tablo için indeksler `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Tablo için AUTO_INCREMENT değeri `comment`
--
ALTER TABLE `comment`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- Tablo için AUTO_INCREMENT değeri `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- Tablo için AUTO_INCREMENT değeri `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Tablo için AUTO_INCREMENT değeri `post`
--
ALTER TABLE `post`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Tablo için AUTO_INCREMENT değeri `post_like`
--
ALTER TABLE `post_like`
  MODIFY `like_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- Tablo için AUTO_INCREMENT değeri `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Tablo için AUTO_INCREMENT değeri `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
