# Blog Platform Setup

This blog is added alongside the existing legacy coursework app. The legacy app
remains in place; only its case-sensitive include path was corrected.

## Requirements

- PHP 8.1+ (the included ddev config uses PHP 8.4) with PDO MySQL, `mbstring`,
  and `fileinfo`.
- MySQL or MariaDB.
- Apache if running without ddev. The included ddev config uses
  `apache-fpm` so the `.htaccess` guards work.
- A database named `week9`.

## Running with ddev

This project includes `.ddev/config.yaml`. The blog detects ddev through
`IS_DDEV_PROJECT` and uses these environment values from the config:

```yaml
BLOG_DB_HOST=db
BLOG_DB_NAME=week9
BLOG_DB_USER=root
BLOG_DB_PASS=root
```

Start the project:

```bash
ddev start
```

Create/import the blog schema once:

```bash
ddev mysql -uroot -proot -e "CREATE DATABASE IF NOT EXISTS week9 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
ddev mysql -uroot -proot week9 < database/blog_schema.sql
```

If the database already exists from an earlier version, apply the profile
migration once instead of re-importing the schema:

```bash
ddev mysql -uroot -proot week9 < database/migrations/2026-12-04_add_profile_fields.sql
```

Ensure uploads are writable:

```bash
ddev exec chmod -R 775 uploads
```

Open the blog. The project name in `.ddev/config.yaml` is `coursework`, so the
default URL is:

- Blog: `https://coursework.ddev.site/blog.php`
- Admin: `https://coursework.ddev.site/admin.php`
- Profiles: `https://coursework.ddev.site/profile.php` (own) or
  `https://coursework.ddev.site/profile.php?id=3` (public)
- Edit profile: `https://coursework.ddev.site/edit-profile.php` (owner only)

If the project was cloned under a different ddev name, run `ddev describe` to
get the project URL.

The project root now serves `blog.php` as the landing page. The legacy
`index.php` is still available at `/index.php`.

## Running without ddev

On XAMPP/LAMP, import the schema with your local MySQL client:

```bash
mysql -u root week9 < database/blog_schema.sql
```

If the database already exists from an earlier version, apply the profile
migration once:

```bash
mysql -u root week9 < database/migrations/2026-12-04_add_profile_fields.sql
```

The blog then falls back to the untouched
`includes/DatabaseConnection.php` connection (`localhost`, `week9`, `root`,
empty password). Make `uploads/` writable by the web server and keep the
`.htaccess` files in place under Apache with `AllowOverride` enabled.

## First admin

1. Open `register.php` and create an account.
2. Promote it:

   ```sql
   UPDATE users SET role = 'admin' WHERE username = 'your_username';
   ```

3. Refresh; the Admin link appears.

No admin account is created automatically.

## Contact email

The public contact form sends to `CONTACT_ADMIN_EMAIL`, configured in
`.ddev/config.yaml` (`admin@example.com` by default). ddev routes PHP `mail()`
to Mailpit, so messages are captured at `https://coursework.ddev.site:8026`
rather than delivered to a real inbox.

For production delivery, configure a real MTA or SMTP transport and set
`CONTACT_ADMIN_EMAIL` to the admin inbox. The visitor's address is used as
`Reply-To`.

## Direct-access protection

`.htaccess` files deny direct HTTP access to `includes/`, `templates/`, and
`database/`. `uploads/.htaccess` blocks directory listing and PHP execution.
These require Apache with `.htaccess` overrides; the included ddev config uses
Apache for that reason.

## Seed data (optional)

Load the included sample content:

```bash
ddev exec php database/generate_seed_images.php
ddev mysql -uroot -proot week9 < database/blog_seed.sql
```

The SQL is idempotent and can be re-run. It creates twenty-six articles,
eleven comments, three local images, and four demo accounts:

| Username | Role | Password |
|---|---|---|
| `alice` | user | `secret123` |
| `ben` | user | `secret123` |
| `chloe` | user | `secret123` |
| `admin` | admin | `secret123` |

## Tests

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

See `tests/manual-checklist.md` for the full manual verification checklist.

## Notes

- The blog uses ddev's `db` service when `IS_DDEV_PROJECT` is set; otherwise it
  uses the legacy `includes/DatabaseConnection.php`.
- The legacy pages remain in place and still use their original
  `localhost`/`root`/empty-password connection. They are not part of the ddev
  blog configuration. The only legacy change is the include-casing fix in
  `jokes.php`, `admin/jokes.php`, and `admin/cats.php`.
- Uploaded image files live in `uploads/`; database rows store their relative
  paths.
