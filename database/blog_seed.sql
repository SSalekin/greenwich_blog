-- Seed data for The Journal blog.
-- Import into the week9 database:
--   ddev mysql -uroot -proot week9 < database/blog_seed.sql
--
-- Demo accounts (all use password: secret123)
--   alice / ben / chloe / admin
--
-- The statements are idempotent: users are upserted, and articles/comments/
-- images are inserted only when the same seed row is not already present.

SET NAMES utf8mb4;

START TRANSACTION;

INSERT INTO users (username, email, password_hash, role, display_name, bio, created_at) VALUES
('alice', 'alice@example.com', '$2y$12$y4GOGglMt5Htagbob8kqy.OlDwoTEJ52TWirt2V25rXGpCVmP/NKa', 'user', 'Alice Hart', 'Notes on design, attention, and the small details that make a page feel calm.', '2026-11-01 09:00:00'),
('ben', 'ben@example.com', '$2y$12$y4GOGglMt5Htagbob8kqy.OlDwoTEJ52TWirt2V25rXGpCVmP/NKa', 'user', 'Ben Okafor', 'Writing about focus, craft, and the quiet parts of the work.', '2026-11-01 09:05:00'),
('chloe', 'chloe@example.com', '$2y$12$y4GOGglMt5Htagbob8kqy.OlDwoTEJ52TWirt2V25rXGpCVmP/NKa', 'user', 'Chloe Lin', 'Reader, journal keeper, and collector of useful routines.', '2026-11-01 09:10:00'),
('admin', 'admin@example.com', '$2y$12$y4GOGglMt5Htagbob8kqy.OlDwoTEJ52TWirt2V25rXGpCVmP/NKa', 'admin', 'Editorial Team', 'Keeping The Journal tidy and useful.', '2026-11-01 09:15:00')
ON DUPLICATE KEY UPDATE
    email = VALUES(email),
    password_hash = VALUES(password_hash),
    role = VALUES(role),
    display_name = VALUES(display_name),
    bio = VALUES(bio);

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'Designing for calm: less interface, more attention',
'Minimal interfaces are not empty interfaces. They are interfaces where every element earns its place. A calm layout gives the writing room to breathe and makes the next action obvious.

Start with one clear hierarchy, a restrained palette, and generous spacing. Remove anything that competes with the content. What remains should feel inevitable.',
'2026-11-04 09:15:00'
FROM users u
WHERE u.username = 'alice'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'Designing for calm: less interface, more attention');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'A field guide to deep work',
'Deep work is a practice, not a personality trait. Protect a block of time, remove the easy distractions, and decide what finished looks like before you begin.

The quality of the work depends on the quality of the attention. Treat focus as the scarce resource and design the day around it.',
'2026-11-12 14:30:00'
FROM users u
WHERE u.username = 'ben'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'A field guide to deep work');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'The quiet power of a daily journal',
'A journal is a small room you return to every day. It does not need to be impressive. It needs to be honest, consistent, and easy to open.

Write one paragraph before the day gets loud. Over time, the pages become a map of what you noticed and what changed.',
'2026-11-18 08:45:00'
FROM users u
WHERE u.username = 'chloe'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'The quiet power of a daily journal');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'Building a reading habit that actually lasts',
'Reading habits fail when they depend on motivation. Make the book visible, keep the session short, and attach it to a routine that already exists.

A few pages at the same time each day is enough. Consistency beats intensity.',
'2026-11-23 19:10:00'
FROM users u
WHERE u.username = 'alice'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'Building a reading habit that actually lasts');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'Notes from a week offline',
'A week offline is not a productivity hack. It is a reminder that the world keeps moving without a feed.

The first day feels slow. By the third, the quiet becomes useful. By the end, the noise is easier to name.',
'2026-11-27 11:05:00'
FROM users u
WHERE u.username = 'ben'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'Notes from a week offline');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'What makes a good homepage?',
'A good homepage answers three questions quickly: what is this, who is it for, and what should I read first?

Start with the most recent work, keep the navigation small, and let the writing carry the page.',
'2026-12-01 10:00:00'
FROM users u
WHERE u.username = 'admin'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'What makes a good homepage?');

INSERT INTO comments (article_id, user_id, comment_text, created_at)
SELECT a.id, u.id, 'The point about inevitability is well made. Fewer elements, better choices.', '2026-11-04 11:20:00'
FROM articles a JOIN users u ON u.username = 'ben'
WHERE a.title = 'Designing for calm: less interface, more attention'
  AND NOT EXISTS (SELECT 1 FROM comments c WHERE c.article_id = a.id AND c.user_id = u.id AND c.comment_text = 'The point about inevitability is well made. Fewer elements, better choices.');

INSERT INTO comments (article_id, user_id, comment_text, created_at)
SELECT a.id, u.id, 'This is the direction I want for my own writing space.', '2026-11-04 15:05:00'
FROM articles a JOIN users u ON u.username = 'chloe'
WHERE a.title = 'Designing for calm: less interface, more attention'
  AND NOT EXISTS (SELECT 1 FROM comments c WHERE c.article_id = a.id AND c.user_id = u.id AND c.comment_text = 'This is the direction I want for my own writing space.');

INSERT INTO comments (article_id, user_id, comment_text, created_at)
SELECT a.id, u.id, 'A useful reminder that restraint is a design decision.', '2026-11-05 08:40:00'
FROM articles a JOIN users u ON u.username = 'admin'
WHERE a.title = 'Designing for calm: less interface, more attention'
  AND NOT EXISTS (SELECT 1 FROM comments c WHERE c.article_id = a.id AND c.user_id = u.id AND c.comment_text = 'A useful reminder that restraint is a design decision.');

INSERT INTO comments (article_id, user_id, comment_text, created_at)
SELECT a.id, u.id, 'Protecting the first block of the day changed everything for me.', '2026-11-12 16:10:00'
FROM articles a JOIN users u ON u.username = 'alice'
WHERE a.title = 'A field guide to deep work'
  AND NOT EXISTS (SELECT 1 FROM comments c WHERE c.article_id = a.id AND c.user_id = u.id AND c.comment_text = 'Protecting the first block of the day changed everything for me.');

INSERT INTO comments (article_id, user_id, comment_text, created_at)
SELECT a.id, u.id, 'I like the idea of defining finished before starting.', '2026-11-13 09:25:00'
FROM articles a JOIN users u ON u.username = 'chloe'
WHERE a.title = 'A field guide to deep work'
  AND NOT EXISTS (SELECT 1 FROM comments c WHERE c.article_id = a.id AND c.user_id = u.id AND c.comment_text = 'I like the idea of defining finished before starting.');

INSERT INTO comments (article_id, user_id, comment_text, created_at)
SELECT a.id, u.id, 'One paragraph before the noise is a good rule.', '2026-11-18 10:00:00'
FROM articles a JOIN users u ON u.username = 'ben'
WHERE a.title = 'The quiet power of a daily journal'
  AND NOT EXISTS (SELECT 1 FROM comments c WHERE c.article_id = a.id AND c.user_id = u.id AND c.comment_text = 'One paragraph before the noise is a good rule.');

INSERT INTO comments (article_id, user_id, comment_text, created_at)
SELECT a.id, u.id, 'The map of what changed is the part that lasts.', '2026-11-18 19:30:00'
FROM articles a JOIN users u ON u.username = 'alice'
WHERE a.title = 'The quiet power of a daily journal'
  AND NOT EXISTS (SELECT 1 FROM comments c WHERE c.article_id = a.id AND c.user_id = u.id AND c.comment_text = 'The map of what changed is the part that lasts.');

INSERT INTO comments (article_id, user_id, comment_text, created_at)
SELECT a.id, u.id, 'Attaching reading to an existing routine is the trick.', '2026-11-24 07:50:00'
FROM articles a JOIN users u ON u.username = 'chloe'
WHERE a.title = 'Building a reading habit that actually lasts'
  AND NOT EXISTS (SELECT 1 FROM comments c WHERE c.article_id = a.id AND c.user_id = u.id AND c.comment_text = 'Attaching reading to an existing routine is the trick.');

INSERT INTO comments (article_id, user_id, comment_text, created_at)
SELECT a.id, u.id, 'The quiet becoming useful is exactly right.', '2026-11-27 18:15:00'
FROM articles a JOIN users u ON u.username = 'alice'
WHERE a.title = 'Notes from a week offline'
  AND NOT EXISTS (SELECT 1 FROM comments c WHERE c.article_id = a.id AND c.user_id = u.id AND c.comment_text = 'The quiet becoming useful is exactly right.');

INSERT INTO comments (article_id, user_id, comment_text, created_at)
SELECT a.id, u.id, 'The three questions are a good checklist.', '2026-12-01 12:05:00'
FROM articles a JOIN users u ON u.username = 'ben'
WHERE a.title = 'What makes a good homepage?'
  AND NOT EXISTS (SELECT 1 FROM comments c WHERE c.article_id = a.id AND c.user_id = u.id AND c.comment_text = 'The three questions are a good checklist.');

INSERT INTO comments (article_id, user_id, comment_text, created_at)
SELECT a.id, u.id, 'Small navigation is underrated.', '2026-12-01 17:45:00'
FROM articles a JOIN users u ON u.username = 'chloe'
WHERE a.title = 'What makes a good homepage?'
  AND NOT EXISTS (SELECT 1 FROM comments c WHERE c.article_id = a.id AND c.user_id = u.id AND c.comment_text = 'Small navigation is underrated.');

INSERT INTO images (article_id, file_path, original_name, mime_type, file_size, alt_text, created_at)
SELECT a.id, 'uploads/seed-calm.png', 'seed-calm.png', 'image/png', 9103, 'Soft blue abstract shapes', '2026-11-04 09:15:00'
FROM articles a
WHERE a.title = 'Designing for calm: less interface, more attention'
  AND NOT EXISTS (SELECT 1 FROM images i WHERE i.article_id = a.id AND i.file_path = 'uploads/seed-calm.png');

INSERT INTO images (article_id, file_path, original_name, mime_type, file_size, alt_text, created_at)
SELECT a.id, 'uploads/seed-deep-work.png', 'seed-deep-work.png', 'image/png', 29086, 'Geometric blue pattern', '2026-11-12 14:30:00'
FROM articles a
WHERE a.title = 'A field guide to deep work'
  AND NOT EXISTS (SELECT 1 FROM images i WHERE i.article_id = a.id AND i.file_path = 'uploads/seed-deep-work.png');

INSERT INTO images (article_id, file_path, original_name, mime_type, file_size, alt_text, created_at)
SELECT a.id, 'uploads/seed-journal.png', 'seed-journal.png', 'image/png', 4982, 'Light blue journal lines', '2026-11-18 08:45:00'
FROM articles a
WHERE a.title = 'The quiet power of a daily journal'
  AND NOT EXISTS (SELECT 1 FROM images i WHERE i.article_id = a.id AND i.file_path = 'uploads/seed-journal.png');

COMMIT;
