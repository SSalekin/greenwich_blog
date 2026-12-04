# Greenwich Blog

A procedural PHP/MySQL blog platform built as a coursework project, alongside the
legacy **Internet Joke Database (IJDB)** application.

Greenwich Blog lets visitors read articles, registered users publish articles
with images and comment on them, and administrators manage users, articles, and
comments. It is deliberately framework-free: plain PHP, PDO, sessions, HTML
templates, CSS, and Apache `.htaccess`.

The project follows the same page-per-action style as the original coursework
app. The legacy IJDB files are preserved, and the root URL now serves the blog.

---

## Features

### Public

- Article list with pagination (10 per page)
- Search by article title, username, or profile display name
- Article pages with text, images, author, dates, and comments
- Public user profiles showing display name, bio, join date, and authored articles
- Contact page to send an email to the admin
- Registration and login

### Registered users

- Publish articles with up to 5 images (JPEG, PNG, GIF, WebP; max 5 MB each)
- Edit and delete their own articles
- Add images and remove existing images while editing
- Comment on any article
- Delete their own comments
- Edit their own profile:
  - Display name
  - Bio
  - Password (requires the current password)
- Username and email are read-only

### Administrators

- Dashboard with counts and recent activity
- Manage all users: promote, demote, delete
- Delete any article or comment
- Self-demotion, self-deletion, and removing the last admin are blocked
- Deleting a user cascades their articles/comments and removes their image files

---

## Tech Stack

| Layer | Technology |
|---|---|
| Language | PHP 8.1+ (ddev uses PHP 8.4) |
| Database | MariaDB 11.8 / MySQL |
| Data access | PDO with prepared statements |
| Auth | PHP sessions, `password_hash()` / `password_verify()` |
| Views | Plain PHP templates + output buffering |
| Styling | One custom stylesheet (`blog.css`), no CSS framework |
| Local environment | ddev with Apache-FPM and MariaDB |
| Tests | Dependency-free plain-PHP test harness |
| Third-party libraries | **None** |

---

## Project Structure

```text
.
├── .ddev/                          # ddev configuration (Apache + DB env)
├── .htaccess                       # Makes blog.php the landing page
│
├── blog.php                        # Article list, search, pagination
├── article.php                     # Single article + comments
├── contact.php                     # Contact form -> admin email
├── profile.php                     # Public/own profile page
├── edit-profile.php                # Owner-only profile editing
├── register.php                    # Registration
├── login.php                       # Login
├── logout.php                      # POST-only logout
├── write.php                       # Create article
├── edit-article.php                # Edit own article (admin: any)
├── delete-article.php              # Delete own article (admin: any)
├── add-comment.php                 # Create comment
├── delete-comment.php              # Delete comment
├── admin.php                       # Admin dashboard
├── admin-users.php                 # User management
├── admin-articles.php              # Article management
├── admin-comments.php              # Comment management
│
├── includes/
│   ├── blog_bootstrap.php          # Session, DB, error handler, layout helpers
│   ├── BlogSupport.php             # Validation, escaping, uploads, helpers
│   ├── BlogFunctions.php           # All blog database queries
│   ├── BlogAuth.php                # Auth, CSRF, flash, authorization
│   ├── DatabaseConnection.php      # Legacy IJDB connection (non-ddev fallback)
│   └── DatabaseFunctions.php       # Legacy IJDB query functions
│
├── templates/
│   ├── blog_layout.html.php        # Blog shell/header/nav/footer
│   ├── blog_list.html.php          # Article cards, search, pagination
│   ├── blog_article.html.php       # Article, images, comments
│   ├── blog_contact.html.php       # Contact form
│   ├── blog_profile.html.php       # Profile view
│   ├── blog_profile_edit.html.php  # Profile editing forms
│   ├── blog_form.html.php          # Create/edit article form
│   ├── blog_auth.html.php          # Login/register form
│   ├── blog_admin_*.html.php       # Admin pages
│   └── *.html.php                  # Legacy IJDB templates
│
├── database/
│   ├── blog_schema.sql             # Full schema for fresh installs
│   ├── blog_seed.sql               # Idempotent seed data
│   ├── generate_seed_images.php    # Generates the seed images
│   └── migrations/
│       └── 2026-12-04_add_profile_fields.sql
│
├── tests/
│   ├── Unit/                       # Validation, auth, templates, uploads
│   ├── Integration/                # Database queries/auth
│   ├── run.php                     # Test runner
│   ├── bootstrap.php               # Test helpers/assertions
│   ├── manual-checklist.md         # Manual QA checklist
│   ├── setup_test_db.sh            # Creates week9_test
│   └── schema_check.sh             # Verifies schema
├── tests.md                        # Recorded automated/manual test results
│
├── uploads/                        # Uploaded/seed images
│   ├── .htaccess                   # Denies PHP execution
│   └── seed-*.png
│
├── index.php, jokes.php, jokes.css # Legacy IJDB app
├── admin/                          # Legacy IJDB admin pages
│
├── blog.css                        # Greenwich Blog styles
├── blog-setup.md                   # Detailed setup notes
├── NAVIGATION.md                   # Mermaid navigation/site-map diagram
├── requirements.md                 # Original coursework requirements
└── detail.md                       # Codebase analysis notes
```

---

## How It Works

### Request flow

Every page is a small controller script:

```text
Request /blog.php
   │
   ├── includes/blog_bootstrap.php
   │      ├── session_start()
   │      ├── load DatabaseConnection.php (or ddev DB env)
   │      ├── load BlogSupport/BlogFunctions/BlogAuth
   │      ├── register global exception handler
   │      └── load current user
   │
   ├── validate input / CSRF / authorization
   ├── call named functions in includes/*.php
   ├── render a template into $output
   └── include templates/blog_layout.html.php
```

There is no router, framework, ORM, or Composer dependency. Each URL maps to a
physical PHP file.

See [NAVIGATION.md](NAVIGATION.md) for the full navigation/site-map diagram,
including public, user, admin, and legacy flows.

### Data layer

All blog SQL lives in `includes/BlogFunctions.php`:

- `blog_query()` — prepared-statement helper
- Users, articles, comments, images — CRUD/query functions
- Pagination/search — `paginated_articles()`
- Profile/article listings — `articles_by_user()`

All queries use prepared statements with bound parameters.

### Authentication and authorization

- Sessions are started with `HttpOnly` and `SameSite=Lax` cookies.
- Login regenerates the session ID and CSRF token.
- Passwords use `password_hash()` / `password_verify()`.
- CSRF tokens protect every POST request.
- Route guards: `require_login()`, `require_admin()`.
- Ownership checks protect article/comment edits and deletes.

### Uploads

- Validated with `finfo` MIME detection and `getimagesize()`
- JPEG/PNG/GIF/WebP only
- Max 5 files per request, 5 MB each
- Random stored filename; original filename kept only as metadata
- Files stored in `uploads/`; rows stored in `images`
- Images are removed from disk when the article/user is deleted

### Search and pagination

- Search is case-insensitive and matches article title, username, or display name.
- Pagination uses `LIMIT`/`OFFSET`, 10 articles per page.
- Out-of-range pages clamp to the last page; invalid pages become page 1.
- Pagination links preserve the search query.

### Contact email

- `contact.php` is public; logged-in users get their name/email prefilled.
- Name, email, subject, and message are validated and escaped.
- Every submission is CSRF-protected and includes a hidden honeypot field.
- A session-based rate limit allows one message per minute.
- The message is sent with PHP `mail()` to `CONTACT_ADMIN_EMAIL`, with the
  visitor's address in `Reply-To`.
- ddev captures the message in Mailpit at `https://coursework.ddev.site:8026`.

---

## Database and ERD

The blog uses four tables in the existing `week9` database.

```mermaid
erDiagram
    USERS ||--o{ ARTICLES : writes
    USERS ||--o{ COMMENTS : posts
    ARTICLES ||--o{ COMMENTS : contains
    ARTICLES ||--o{ IMAGES : has

    USERS {
        int id PK
        varchar username UK
        varchar email UK
        varchar display_name
        text bio
        varchar password_hash
        enum role
        datetime created_at
    }

    ARTICLES {
        int id PK
        int user_id FK
        varchar title
        mediumtext body
        datetime created_at
        datetime updated_at
    }

    COMMENTS {
        int id PK
        int article_id FK
        int user_id FK
        text comment_text
        datetime created_at
    }

    IMAGES {
        int id PK
        int article_id FK
        varchar file_path
        varchar original_name
        varchar mime_type
        int file_size
        varchar alt_text
        datetime created_at
    }
```

Relationships:

- A user writes many articles.
- A user writes many comments.
- An article contains many comments.
- An article contains many images.
- Deleting an article cascades its comments and image rows.
- Deleting a user cascades their articles and comments.

### Legacy IJDB schema

The legacy app shares the `week9` database but uses separate tables:

```mermaid
erDiagram
    AUTHOR ||--o{ JOKE : writes
    CATEGORY ||--o{ JOKE : classifies

    AUTHOR {
        int id PK
        varchar name
        varchar email
    }

    CATEGORY {
        int id PK
        varchar categoryName
    }

    JOKE {
        int id PK
        text joketext
        date jokedate
        int authorid FK
        int categoryid FK
    }
```

---

## Setup

### Option 1: ddev (recommended for this project)

The repository includes `.ddev/config.yaml` with:

- Apache-FPM (so `.htaccess` protections work)
- MariaDB 11.8
- DB environment values: host `db`, database `week9`, user `root`, password `root`

Start the project:

```bash
ddev start
```

Create and import the schema (fresh database):

```bash
ddev mysql -uroot -proot -e "CREATE DATABASE IF NOT EXISTS week9 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
ddev mysql -uroot -proot week9 < database/blog_schema.sql
```

If you already have an older `week9` database, apply the profile migration once
instead of re-importing the schema:

```bash
ddev mysql -uroot -proot week9 < database/migrations/2026-12-04_add_profile_fields.sql
```

Make uploads writable:

```bash
ddev exec chmod -R 775 uploads
```

Open the site:

- Landing/blog: `https://coursework.ddev.site/`
- Blog page: `https://coursework.ddev.site/blog.php`
- Admin: `https://coursework.ddev.site/admin.php`
- Profile: `https://coursework.ddev.site/profile.php`
- Contact: `https://coursework.ddev.site/contact.php`
- Mailpit (captured email): `https://coursework.ddev.site:8026`

The contact form uses PHP `mail()`, which ddev routes to Mailpit. Change
`CONTACT_ADMIN_EMAIL` in `.ddev/config.yaml` to the real admin inbox. For real
external delivery, a configured MTA or SMTP transport is required in production.

If the project has a different ddev name, run `ddev describe` to get the URL.

### Option 2: XAMPP / LAMP

Requirements:

- PHP 8.1+ with PDO MySQL, `mbstring`, and `fileinfo`
- MySQL or MariaDB
- Apache with `AllowOverride` enabled (for the `.htaccess` files)

Create/import the schema:

```bash
mysql -u root week9 < database/blog_schema.sql
```

For an existing database, apply the migration:

```bash
mysql -u root week9 < database/migrations/2026-12-04_add_profile_fields.sql
```

Make `uploads/` writable by the web server. The blog falls back to
`includes/DatabaseConnection.php` outside ddev.

---

## Seed Data

The optional seed data creates:

- **26 articles**
- **11 comments**
- **3 local images**
- **4 demo accounts**

```bash
ddev exec php database/generate_seed_images.php
ddev mysql -uroot -proot week9 < database/blog_seed.sql
```

The SQL is idempotent and can be re-run.

| Username | Role | Password |
|---|---|---|
| `alice` | user | `secret123` |
| `ben` | user | `secret123` |
| `chloe` | user | `secret123` |
| `admin` | admin | `secret123` |

To make another account an admin:

```sql
UPDATE users SET role = 'admin' WHERE username = 'your_username';
```

---

## Running Tests

The project has a dependency-free test harness with unit and integration tests.

With ddev:

```bash
ddev mysql -uroot -proot -e "DROP DATABASE IF EXISTS week9_test; CREATE DATABASE week9_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
ddev mysql -uroot -proot week9_test < database/blog_schema.sql
ddev exec env BLOG_TEST_DSN='mysql:host=db;dbname=week9_test;charset=utf8mb4' BLOG_TEST_USER=root BLOG_TEST_PASS=root php tests/run.php
```

Without ddev:

```bash
bash tests/setup_test_db.sh
php tests/run.php
```

Current suite: **55 tests**, all passing.

Manual QA checklist: `tests/manual-checklist.md`.

Recorded results: [`tests.md`](tests.md).

---

## Security Notes

- All SQL uses PDO prepared statements with bound parameters.
- All dynamic output is escaped through `e()`.
- CSRF tokens protect every POST form.
- Passwords are hashed with `password_hash()`.
- Session cookies use `HttpOnly` and `SameSite=Lax`.
- Uploads are MIME-validated, size-limited, randomly named, and never stored with
  executable extensions.
- `.htaccess` files deny direct access to `includes/`, `templates/`, and
  `database/`, and block PHP execution in `uploads/`.
- Unexpected exceptions are logged and rendered as a generic 500 page.

The `.htaccess` protections require **Apache** with overrides enabled. The ddev
configuration uses Apache-FPM for this reason.

---

## Legacy IJDB App

The original Internet Joke Database remains in the repository:

- `index.php`, `jokes.php`, `jokes.css`
- `admin/*.php`
- `includes/DatabaseConnection.php`, `includes/DatabaseFunctions.php`
- legacy templates in `templates/`

The legacy pages still use their original `localhost`/`root`/empty-password
connection and are not configured for ddev. The case-sensitive include bug in
`jokes.php`, `admin/jokes.php`, and `admin/cats.php` has been fixed.

The root `.htaccess` makes `blog.php` the landing page; the legacy app remains
available at `/index.php`, `/jokes.php`, and `/admin/`.

---

## Notes and Limitations

- The contact form uses PHP `mail()`; ddev captures it in Mailpit. Real inbox
  delivery requires a configured MTA/SMTP transport.
- Comments cannot be edited.
- Image metadata cannot be edited; images can be added or removed.
- Admin tables and profile article lists are not paginated.
- Pagination uses offset-based `LIMIT`/`OFFSET`.
- This is a coursework project; it is not intended for production deployment
  without further hardening, configuration, and email/backup infrastructure.
