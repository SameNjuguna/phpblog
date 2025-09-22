-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 22, 2025 at 04:57 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `blogdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `title`, `content`, `created_at`) VALUES
(1, 2, '✈️ How to Travel the World on a Budget (Without Selling Your Kidneys)', 'So, you want to travel but your bank account is giving major “Netflix subscription and vibes” energy. Good news — you can still see the world without emptying your wallet or selling your soul to a shady airline credit card. Here’s how to pull it off:\\r\\n\\r\\n🛫 1. Flights: Become a Ticket Ninja\\r\\n\\r\\nAirfare is usually the biggest cash-sucker, so let’s slash it.\\r\\n\\r\\nIncognito Mode Is Your Bestie – Flight prices creep up if they see you stalking the same route. Go undercover.\\r\\n\\r\\nBudget Airlines – Yes, they’ll charge you for breathing, but you’ll get there cheap.\\r\\n\\r\\nFlexible Dates – Tuesday at 3 a.m.? Perfect. That’s when cheap flights live.\\r\\n\\r\\nPro Tip: Don’t be loyal. Your relationship is with the price, not the airline.\\r\\n\\r\\n🏠 2. Accommodation: Skip the Fancy Sheets\\r\\n\\r\\nForget $300 hotels. Your bed doesn’t need Egyptian cotton to be cozy.\\r\\n\\r\\nHostels – Think college dorm vibes, but with people from around the world.\\r\\n\\r\\nAirbnb or Couchsurfing – Stay in someone’s house and pretend you’re a local.\\r\\n\\r\\nHouse-Sitting – Watch someone’s pets, get free accommodation. Win-win.\\r\\n\\r\\nBonus: Hostels = instant friends + free tips on where to go (and what NOT to pay for).\\r\\n\\r\\n🍜 3. Food: Stop Paying Tourist Taxes\\r\\n\\r\\nEating out 3x a day? Cute, but your wallet hates you.\\r\\n\\r\\nStreet Food > Fancy Restaurants – Cheaper, tastier, and way more authentic.\\r\\n\\r\\nSupermarkets Are Your Friend – Grab bread, cheese, fruit. Boom — picnic.\\r\\n\\r\\nCook Where You Stay – If your hostel has a kitchen, take advantage.\\r\\n\\r\\nAnd please, skip the $8 Starbucks latte. You’re in Italy. Espresso is like $1.\\r\\n\\r\\n🚇 4. Getting Around: Walk, Don’t Uber\\r\\n\\r\\nYou’d be surprised how much money you waste on rides.\\r\\n\\r\\nPublic Transit – Buy a day pass and hop around like a local.\\r\\n\\r\\nWalk – Free exercise + you’ll actually see the city.\\r\\n\\r\\nRent a Bike or Scooter – Fun, cheap, and very Instagrammable.\\r\\n\\r\\n🎟 5. Free Stuff Is Everywhere (If You Look Hard Enough)\\r\\n\\r\\nTravel isn’t about spending money — it’s about experiences.\\r\\n\\r\\nFree Walking Tours – Just tip the guide what you can.\\r\\n\\r\\nMuseums on Free Days – Yes, even the fancy ones have them.\\r\\n\\r\\nNature – Beaches, mountains, sunsets — all 100% free.\\r\\n\\r\\n💡 Final Thoughts\\r\\n\\r\\nTraveling on a budget isn’t about sacrificing fun — it’s about being smart. Spend on what actually matters (that epic hike, that weird local dish, that one souvenir you’ll actually keep). Cut costs on the boring stuff.\\r\\n\\r\\nRemember: you don’t need a fat wallet to collect cool stories — just a bit of hustle and a lot of curiosity.', '2025-09-16 12:02:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user','blogger') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'horn', 'horn@gmail.com', '$2y$10$KSAwp/hDDWO7BVfjdjKcOOTTMW6ZPgpUCLnYkqbAPf3rUvJl9D6tO', 'blogger', '2025-09-16 11:33:49'),
(2, 'long', 'long@gmail.com', '$2y$10$OQU0xkSIv3qskyGYplTzr.5LoQMJZT23fnx0VPl2k7LZlvJJoREIu', 'blogger', '2025-09-16 11:41:33'),
(3, 'jane', 'jane@jane.com', '$2y$10$QqRQv6SN.yULbouFsZfmcuwo4JetOhqzSdSh.LyQXiXsDzmzBc5Ku', 'user', '2025-09-16 12:37:48'),
(4, 'King Long', 'kinglong@gmail.com', '$2y$10$Q6iYpxrTNwh1J0obuaV2YeFy4GIbushk2JeRLjV4gN.fCXjL9B/lq', 'blogger', '2025-09-22 11:11:53'),
(5, 'David Lone', 'davidlone@gmail.com', '$2y$10$fM17sPnBAYB0Q5qEpjHRQ.aXOMkiT.9GwTp6qjzWpDpEQO00znG9e', 'user', '2025-09-22 12:25:24'),
(6, 'king Julian', 'kingjulian@gmail.com', '$2y$10$BZ/Cfullqwi9.O6gB6yB1ulQTFy9W1zDz.eh9tSblpGZafq3UanAO', 'blogger', '2025-09-22 12:38:22'),
(7, 'David king', 'davidking@gmail.com', '$2y$10$yCEhkFBPCgp45ie0GD5xHuXFsuKehf.aMosF/oItTkjM4bkBEf7Sa', 'user', '2025-09-22 13:59:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
