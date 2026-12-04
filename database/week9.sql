-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: db:3306
-- Generation Time: Dec 04, 2026 at 10:16 PM
-- Server version: 11.8.9-MariaDB-ubu2404-log
-- PHP Version: 8.3.35

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `week9`
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `body` mediumtext NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `user_id`, `title`, `body`, `created_at`, `updated_at`) VALUES
(3, 3, 'Designing for calm: less interface, more attention', 'Minimal interfaces are not empty interfaces. They are interfaces where every element earns its place. A calm layout gives the writing room to breathe and makes the next action obvious.\n\nStart with one clear hierarchy, a restrained palette, and generous spacing. Remove anything that competes with the content. What remains should feel inevitable.', '2026-11-04 09:15:00', '2026-12-04 18:00:22'),
(4, 4, 'A field guide to deep work', 'Deep work is a practice, not a personality trait. Protect a block of time, remove the easy distractions, and decide what finished looks like before you begin.\n\nThe quality of the work depends on the quality of the attention. Treat focus as the scarce resource and design the day around it.', '2026-11-12 14:30:00', '2026-12-04 18:00:22'),
(5, 5, 'The quiet power of a daily journal', 'A journal is a small room you return to every day. It does not need to be impressive. It needs to be honest, consistent, and easy to open.\n\nWrite one paragraph before the day gets loud. Over time, the pages become a map of what you noticed and what changed.', '2026-11-18 08:45:00', '2026-12-04 18:00:22'),
(6, 3, 'Building a reading habit that actually lasts', 'Reading habits fail when they depend on motivation. Make the book visible, keep the session short, and attach it to a routine that already exists.\n\nA few pages at the same time each day is enough. Consistency beats intensity.', '2026-11-23 19:10:00', '2026-12-04 18:00:22'),
(7, 4, 'Notes from a week offline', 'A week offline is not a productivity hack. It is a reminder that the world keeps moving without a feed.\n\nThe first day feels slow. By the third, the quiet becomes useful. By the end, the noise is easier to name.', '2026-11-27 11:05:00', '2026-12-04 18:00:22'),
(8, 6, 'What makes a good homepage?', 'A good homepage answers three questions quickly: what is this, who is it for, and what should I read first?\n\nStart with the most recent work, keep the navigation small, and let the writing carry the page.', '2026-12-01 10:00:00', '2026-12-04 18:00:22'),
(9, 3, 'The case for a smaller toolkit', 'Most projects do not need another tool. They need a smaller set of tools used with more care. Every new app adds a place to check, a login to remember, and a decision to make.\n\nChoose a few tools that fit the work. Learn them well. The goal is not to collect options; it is to make the next step obvious.', '2026-10-06 09:20:00', '2026-12-04 21:31:50'),
(10, 4, 'How to start when the task is vague', 'A vague task is usually a task that has not been defined yet. Before you start, write down what finished looks like in one sentence.\n\nThen list the smallest next action. If the action still feels unclear, split it again. Clarity is often a product of narrowing, not planning.', '2026-10-09 14:10:00', '2026-12-04 21:31:50'),
(11, 5, 'A notebook is a thinking tool', 'A notebook is not an archive. It is a place to think in public with yourself. The value comes from the act of writing, not from keeping every page perfect.\n\nUse it to capture questions, sketches, and half-formed ideas. Review it weekly and keep only what still has energy.', '2026-10-13 08:30:00', '2026-12-04 21:31:50'),
(12, 6, 'Editing is where the work begins', 'A first draft is a pile of useful material. Editing is the work of turning that material into something another person can follow.\n\nCut the parts that repeat. Move the point earlier. Read the result aloud and fix the places where you stumble.', '2026-10-16 11:45:00', '2026-12-04 21:31:50'),
(13, 3, 'Designing a homepage that earns trust', 'A homepage has a short window to answer three questions: what is this, who is it for, and why should I stay? Clear hierarchy matters more than decoration.\n\nLead with the work. Keep the navigation small. Let the writing do the persuading.', '2026-10-20 10:05:00', '2026-12-04 21:31:50'),
(14, 4, 'The cost of context switching', 'Every switch has a tail. The visible interruption is short, but the recovery time is longer than most of us admit.\n\nGroup similar work together and protect one block for the task that matters. Fewer transitions often produce more finished work than a busy calendar.', '2026-10-23 15:25:00', '2026-12-04 21:31:50'),
(15, 5, 'Reading slowly on purpose', 'Speed reading is a useful skill for some material and a terrible default for everything else. Some books reward a slower pace.\n\nRead a page twice. Mark one sentence that changed your mind. Let the idea settle before moving on.', '2026-10-27 07:55:00', '2026-12-04 21:31:50'),
(16, 6, 'A short guide to better headlines', 'A headline should promise something specific. Cleverness is optional; clarity is not.\n\nName the reader, the problem, or the outcome. Then remove every word that does not help the promise.', '2026-10-30 13:15:00', '2026-12-04 21:31:50'),
(17, 3, 'White space is not wasted space', 'Empty space is a design material. It separates ideas, lowers the cost of reading, and gives important elements room to be seen.\n\nWhen a layout feels crowded, remove an element before shrinking everything. The page will usually become easier to use.', '2026-11-02 09:40:00', '2026-12-04 21:31:50'),
(18, 4, 'Building a second brain that you actually use', 'A knowledge system only works if it helps you find and use an idea later. Collecting is the easy part; retrieval is the point.\n\nKeep a small inbox, write short summaries in your own words, and link notes to a project. A system you do not open is just storage.', '2026-11-05 16:00:00', '2026-12-04 21:31:50'),
(19, 5, 'Morning pages without the pressure', 'Morning pages are not a performance. They are a way to clear the noise before the day starts.\n\nWrite for ten minutes without editing. If you miss a day, begin again the next morning. Consistency matters more than a perfect streak.', '2026-11-08 08:10:00', '2026-12-04 21:31:50'),
(20, 6, 'What we mean by editorial quality', 'Editorial quality is not a matter of sounding formal. It is the result of care: accurate claims, clear structure, and respect for the reader.\n\nGood editing removes confusion. It does not remove the writer\'s voice.', '2026-11-11 12:30:00', '2026-12-04 21:31:50'),
(21, 3, 'Typography for people who are not designers', 'You do not need a large type system to make a page readable. Start with one family, a comfortable size, and generous line height.\n\nLimit the number of weights and keep the measure between 60 and 75 characters. Small choices repeated with discipline create a calm page.', '2026-11-14 10:50:00', '2026-12-04 21:31:50'),
(22, 4, 'The two-list method for a calmer week', 'Keep two lists: what must happen this week and what can wait. The second list is not a failure; it is a boundary.\n\nReview both lists on Friday. Move only what still deserves attention. Most weeks become calmer when the list has an edge.', '2026-11-16 14:40:00', '2026-12-04 21:31:50'),
(23, 5, 'Walking as a creative practice', 'A walk without a podcast can be surprisingly productive. Movement gives the mind enough structure to wander without getting lost.\n\nBring a question and leave the phone in your pocket. Notice what you notice. Write it down when you return.', '2026-11-19 09:05:00', '2026-12-04 21:31:50'),
(24, 6, 'Writing a bio that sounds like you', 'A good bio is specific without becoming a resume. It tells the reader what you care about and what you bring to the work.\n\nKeep it short. Mention one useful detail, one point of view, and where to find more. Read it aloud to hear whether it sounds human.', '2026-11-21 11:20:00', '2026-12-04 21:31:50'),
(25, 3, 'A practical guide to image alt text', 'Alt text is part of the content, not an afterthought. Describe what matters in the image for someone who cannot see it.\n\nSkip phrases like image of. Say what the image shows and why it matters in this context. Keep it short unless the detail is essential.', '2026-11-24 13:35:00', '2026-12-04 21:31:50'),
(26, 4, 'When to stop researching and start making', 'Research feels like progress because it is always available. At some point it becomes a way to delay the first draft.\n\nSet a research budget: a time box, a source limit, or a question you need answered. When the budget is spent, make something small and learn from it.', '2026-11-26 15:50:00', '2026-12-04 21:31:50'),
(27, 5, 'The pleasure of a finished notebook', 'A finished notebook is not a trophy. It is evidence that you showed up long enough to fill the pages.\n\nBefore starting a new one, read the old one quickly. Notice the questions that repeated. They are often a better map than a fresh plan.', '2026-11-28 08:25:00', '2026-12-04 21:31:50'),
(28, 6, 'Small rituals for better publishing', 'Publishing gets easier when the last steps are routine. Keep a short checklist: read once for clarity, check links, review the title, and preview the page.\n\nA small ritual removes the friction that turns a finished draft into an unfinished task.', '2026-12-03 09:30:00', '2026-12-04 21:31:50'),
(30, 2, 'Article A', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since 1966, when designers at Letraset and James Mosley, the librarian at St Bride Printing Library in London, took a 1914 Cicero translation and scrambled it to make dummy text for Letraset\'s Body Type sheets. It has survived not only many decades, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised thanks to these sheets and more recently with desktop publishing software like Aldus PageMaker and Microsoft Word including versions of Lorem Ipsum.', '2026-12-04 21:58:01', '2026-12-04 21:58:01'),
(32, 2, 'Greatest of the humankind', 'Here are some of the greatest human to have ever lived.', '2026-12-05 04:46:35', '2026-12-05 04:46:35');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(10) UNSIGNED NOT NULL,
  `article_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `comment_text` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `article_id`, `user_id`, `comment_text`, `created_at`) VALUES
(2, 3, 4, 'The point about inevitability is well made. Fewer elements, better choices.', '2026-11-04 11:20:00'),
(3, 3, 5, 'This is the direction I want for my own writing space.', '2026-11-04 15:05:00'),
(4, 3, 6, 'A useful reminder that restraint is a design decision.', '2026-11-05 08:40:00'),
(5, 4, 3, 'Protecting the first block of the day changed everything for me.', '2026-11-12 16:10:00'),
(6, 4, 5, 'I like the idea of defining finished before starting.', '2026-11-13 09:25:00'),
(7, 5, 4, 'One paragraph before the noise is a good rule.', '2026-11-18 10:00:00'),
(8, 5, 3, 'The map of what changed is the part that lasts.', '2026-11-18 19:30:00'),
(9, 6, 5, 'Attaching reading to an existing routine is the trick.', '2026-11-24 07:50:00'),
(10, 7, 3, 'The quiet becoming useful is exactly right.', '2026-11-27 18:15:00'),
(11, 8, 4, 'The three questions are a good checklist.', '2026-12-01 12:05:00'),
(12, 8, 5, 'Small navigation is underrated.', '2026-12-01 17:45:00'),
(13, 25, 2, 'Could you add more images', '2026-12-04 22:21:08');

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int(10) UNSIGNED NOT NULL,
  `article_id` int(10) UNSIGNED NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `mime_type` varchar(100) NOT NULL,
  `file_size` int(10) UNSIGNED NOT NULL,
  `alt_text` varchar(255) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `article_id`, `file_path`, `original_name`, `mime_type`, `file_size`, `alt_text`, `created_at`) VALUES
(3, 3, 'uploads/seed-calm.png', 'seed-calm.png', 'image/png', 9103, 'Soft blue abstract shapes', '2026-11-04 09:15:00'),
(4, 4, 'uploads/seed-deep-work.png', 'seed-deep-work.png', 'image/png', 29086, 'Geometric blue pattern', '2026-11-12 14:30:00'),
(5, 5, 'uploads/seed-journal.png', 'seed-journal.png', 'image/png', 4982, 'Light blue journal lines', '2026-11-18 08:45:00'),
(12, 32, 'uploads/a31f27ccd48c835e165301c2b087f500.png', 'Screenshot 2026-10-13 081743.png', 'image/png', 82504, 'Greatest of the humankind', '2026-12-05 04:46:35'),
(13, 32, 'uploads/3e931255cf631cf7690f7449724735bb.png', 'Screenshot 2026-10-13 081752.png', 'image/png', 157997, 'Greatest of the humankind', '2026-12-05 04:46:35'),
(14, 32, 'uploads/c68ed20b0392ed5a2bcc6028d07210fc.png', 'Screenshot 2026-10-13 081803.png', 'image/png', 80259, 'Greatest of the humankind', '2026-12-05 04:46:35'),
(15, 32, 'uploads/d15aa127af2d954ac0712959561ec42a.png', 'Screenshot 2026-10-13 081813.png', 'image/png', 95318, 'Greatest of the humankind', '2026-12-05 04:46:35'),
(16, 32, 'uploads/aec31ed21f7c3b3c88e724998f60db90.png', 'Screenshot 2026-10-13 081842.png', 'image/png', 96432, 'Greatest of the humankind', '2026-12-05 04:46:35');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(30) NOT NULL,
  `email` varchar(255) NOT NULL,
  `display_name` varchar(80) NOT NULL DEFAULT '',
  `bio` text DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `display_name`, `bio`, `password_hash`, `role`, `created_at`) VALUES
(1, 'ddevuser', 'ddevuser@example.com', '', NULL, '$2y$12$AClSQiNPc.sKxlkiqwl0deEQpQyC74qlERto8974dh0hqmx/VhknK', 'admin', '2026-12-04 17:43:41'),
(2, 'Salekin', 'sjsalekin@gmail.com', 'Salekin', 'I am a student of University of Greenwich', '$2y$12$s1BsG2wFn9MT2/6oDBgb3e79UpE5SOVqwV01N9PmyaMLqPHojAXIC', 'user', '2026-12-04 17:57:28'),
(3, 'alice', 'alice@example.com', 'Alice Hart', 'Notes on design, attention, and the small details that make a page feel calm.', '$2y$12$y4GOGglMt5Htagbob8kqy.OlDwoTEJ52TWirt2V25rXGpCVmP/NKa', 'user', '2026-11-01 09:00:00'),
(4, 'ben', 'ben@example.com', 'Ben Okafor', 'Writing about focus, craft, and the quiet parts of the work.', '$2y$12$y4GOGglMt5Htagbob8kqy.OlDwoTEJ52TWirt2V25rXGpCVmP/NKa', 'user', '2026-11-01 09:05:00'),
(5, 'chloe', 'chloe@example.com', 'Chloe Lin', 'Reader, journal keeper, and collector of useful routines.', '$2y$12$y4GOGglMt5Htagbob8kqy.OlDwoTEJ52TWirt2V25rXGpCVmP/NKa', 'user', '2026-11-01 09:10:00'),
(6, 'admin', 'admin@example.com', 'Editorial Team', 'Keeping The Journal tidy and useful.', '$2y$12$y4GOGglMt5Htagbob8kqy.OlDwoTEJ52TWirt2V25rXGpCVmP/NKa', 'admin', '2026-11-01 09:15:00'),
(36, '111111111111111a', 'salekin@gmail.com', '111111111111111a', NULL, '$2y$12$M/c54cg3WHrBqC/WEsCbeeEcs.OHhFABK/giQOGrANcHFG.n0sBv6', 'user', '2026-12-05 03:19:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_articles_created` (`created_at`),
  ADD KEY `idx_articles_user` (`user_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_comments_article` (`article_id`),
  ADD KEY `idx_comments_user` (`user_id`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_images_article` (`article_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `fk_articles_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `fk_comments_article` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_comments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `images`
--
ALTER TABLE `images`
  ADD CONSTRAINT `fk_images_article` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
