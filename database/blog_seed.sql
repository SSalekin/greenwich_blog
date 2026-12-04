-- Seed data for Greenwich Blog blog.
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
('admin', 'admin@example.com', '$2y$12$y4GOGglMt5Htagbob8kqy.OlDwoTEJ52TWirt2V25rXGpCVmP/NKa', 'admin', 'Editorial Team', 'Keeping Greenwich Blog tidy and useful.', '2026-11-01 09:15:00')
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

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'The case for a smaller toolkit',
'Most projects do not need another tool. They need a smaller set of tools used with more care. Every new app adds a place to check, a login to remember, and a decision to make.

Choose a few tools that fit the work. Learn them well. The goal is not to collect options; it is to make the next step obvious.',
'2026-10-06 09:20:00'
FROM users u
WHERE u.username = 'alice'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'The case for a smaller toolkit');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'How to start when the task is vague',
'A vague task is usually a task that has not been defined yet. Before you start, write down what finished looks like in one sentence.

Then list the smallest next action. If the action still feels unclear, split it again. Clarity is often a product of narrowing, not planning.',
'2026-10-09 14:10:00'
FROM users u
WHERE u.username = 'ben'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'How to start when the task is vague');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'A notebook is a thinking tool',
'A notebook is not an archive. It is a place to think in public with yourself. The value comes from the act of writing, not from keeping every page perfect.

Use it to capture questions, sketches, and half-formed ideas. Review it weekly and keep only what still has energy.',
'2026-10-13 08:30:00'
FROM users u
WHERE u.username = 'chloe'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'A notebook is a thinking tool');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'Editing is where the work begins',
'A first draft is a pile of useful material. Editing is the work of turning that material into something another person can follow.

Cut the parts that repeat. Move the point earlier. Read the result aloud and fix the places where you stumble.',
'2026-10-16 11:45:00'
FROM users u
WHERE u.username = 'admin'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'Editing is where the work begins');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'Designing a homepage that earns trust',
'A homepage has a short window to answer three questions: what is this, who is it for, and why should I stay? Clear hierarchy matters more than decoration.

Lead with the work. Keep the navigation small. Let the writing do the persuading.',
'2026-10-20 10:05:00'
FROM users u
WHERE u.username = 'alice'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'Designing a homepage that earns trust');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'The cost of context switching',
'Every switch has a tail. The visible interruption is short, but the recovery time is longer than most of us admit.

Group similar work together and protect one block for the task that matters. Fewer transitions often produce more finished work than a busy calendar.',
'2026-10-23 15:25:00'
FROM users u
WHERE u.username = 'ben'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'The cost of context switching');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'Reading slowly on purpose',
'Speed reading is a useful skill for some material and a terrible default for everything else. Some books reward a slower pace.

Read a page twice. Mark one sentence that changed your mind. Let the idea settle before moving on.',
'2026-10-27 07:55:00'
FROM users u
WHERE u.username = 'chloe'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'Reading slowly on purpose');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'A short guide to better headlines',
'A headline should promise something specific. Cleverness is optional; clarity is not.

Name the reader, the problem, or the outcome. Then remove every word that does not help the promise.',
'2026-10-30 13:15:00'
FROM users u
WHERE u.username = 'admin'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'A short guide to better headlines');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'White space is not wasted space',
'Empty space is a design material. It separates ideas, lowers the cost of reading, and gives important elements room to be seen.

When a layout feels crowded, remove an element before shrinking everything. The page will usually become easier to use.',
'2026-11-02 09:40:00'
FROM users u
WHERE u.username = 'alice'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'White space is not wasted space');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'Building a second brain that you actually use',
'A knowledge system only works if it helps you find and use an idea later. Collecting is the easy part; retrieval is the point.

Keep a small inbox, write short summaries in your own words, and link notes to a project. A system you do not open is just storage.',
'2026-11-05 16:00:00'
FROM users u
WHERE u.username = 'ben'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'Building a second brain that you actually use');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'Morning pages without the pressure',
'Morning pages are not a performance. They are a way to clear the noise before the day starts.

Write for ten minutes without editing. If you miss a day, begin again the next morning. Consistency matters more than a perfect streak.',
'2026-11-08 08:10:00'
FROM users u
WHERE u.username = 'chloe'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'Morning pages without the pressure');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'What we mean by editorial quality',
'Editorial quality is not a matter of sounding formal. It is the result of care: accurate claims, clear structure, and respect for the reader.

Good editing removes confusion. It does not remove the writer''s voice.',
'2026-11-11 12:30:00'
FROM users u
WHERE u.username = 'admin'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'What we mean by editorial quality');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'Typography for people who are not designers',
'You do not need a large type system to make a page readable. Start with one family, a comfortable size, and generous line height.

Limit the number of weights and keep the measure between 60 and 75 characters. Small choices repeated with discipline create a calm page.',
'2026-11-14 10:50:00'
FROM users u
WHERE u.username = 'alice'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'Typography for people who are not designers');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'The two-list method for a calmer week',
'Keep two lists: what must happen this week and what can wait. The second list is not a failure; it is a boundary.

Review both lists on Friday. Move only what still deserves attention. Most weeks become calmer when the list has an edge.',
'2026-11-16 14:40:00'
FROM users u
WHERE u.username = 'ben'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'The two-list method for a calmer week');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'Walking as a creative practice',
'A walk without a podcast can be surprisingly productive. Movement gives the mind enough structure to wander without getting lost.

Bring a question and leave the phone in your pocket. Notice what you notice. Write it down when you return.',
'2026-11-19 09:05:00'
FROM users u
WHERE u.username = 'chloe'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'Walking as a creative practice');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'Writing a bio that sounds like you',
'A good bio is specific without becoming a resume. It tells the reader what you care about and what you bring to the work.

Keep it short. Mention one useful detail, one point of view, and where to find more. Read it aloud to hear whether it sounds human.',
'2026-11-21 11:20:00'
FROM users u
WHERE u.username = 'admin'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'Writing a bio that sounds like you');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'A practical guide to image alt text',
'Alt text is part of the content, not an afterthought. Describe what matters in the image for someone who cannot see it.

Skip phrases like image of. Say what the image shows and why it matters in this context. Keep it short unless the detail is essential.',
'2026-11-24 13:35:00'
FROM users u
WHERE u.username = 'alice'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'A practical guide to image alt text');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'When to stop researching and start making',
'Research feels like progress because it is always available. At some point it becomes a way to delay the first draft.

Set a research budget: a time box, a source limit, or a question you need answered. When the budget is spent, make something small and learn from it.',
'2026-11-26 15:50:00'
FROM users u
WHERE u.username = 'ben'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'When to stop researching and start making');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'The pleasure of a finished notebook',
'A finished notebook is not a trophy. It is evidence that you showed up long enough to fill the pages.

Before starting a new one, read the old one quickly. Notice the questions that repeated. They are often a better map than a fresh plan.',
'2026-11-28 08:25:00'
FROM users u
WHERE u.username = 'chloe'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'The pleasure of a finished notebook');

INSERT INTO articles (user_id, title, body, created_at)
SELECT u.id, 'Small rituals for better publishing',
'Publishing gets easier when the last steps are routine. Keep a short checklist: read once for clarity, check links, review the title, and preview the page.

A small ritual removes the friction that turns a finished draft into an unfinished task.',
'2026-12-03 09:30:00'
FROM users u
WHERE u.username = 'admin'
  AND NOT EXISTS (SELECT 1 FROM articles a WHERE a.title = 'Small rituals for better publishing');

COMMIT;
