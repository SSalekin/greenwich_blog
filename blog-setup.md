# Blog Platform Setup

This blog is added alongside the existing Internet Joke Database (IJDB). **No
old IJDB file is modified.** Existing pages (`index.php`, `jokes.php`,
`admin/*`) keep working exactly as before.

## Requirements

- PHP 8.x with the PDO MySQL extension.
- MySQL or MariaDB.
- Apache (XAMPP works out of the box). No URL rewriting is required.
- The existing `week9` database used by IJDB.

## 1. Import the schema

From the project root:

```bash
mysql -u root week9 < database/blog_schema.sql
```

This adds four tables: `users`, `articles`, `comments`, and `images`.

## 2. Prepare uploads

Create the `uploads/` directory if it is missing and make it writable by the web
server:

```bash
mkdir -p uploads
chmod 775 uploads
```

Keep `uploads/.htaccess` in place where Apache allows `.htaccess` overrides. It
disables directory listing and blocks PHP execution in the uploads directory.

## 3. Create the first user and admin

1. Open `register.php` in the browser and create an account.
2. Promote that account to admin:

   ```sql
   UPDATE users SET role = 'admin' WHERE username = 'your_username';
   ```

3. Refresh the page. The Admin link appears in the navigation.

No admin account is created automatically.

## 4. Access the blog

Assuming the project is served at `http://localhost/coursework/`:

- Blog home: `http://localhost/coursework/blog.php`
- Article list: `http://localhost/coursework/blog.php?page=1`
- Admin: `http://localhost/coursework/admin.php`
- Old IJDB home: `http://localhost/coursework/index.php`

All links are relative, so the blog also works when the project is served from
the document root.

## 5. Direct-access protection

New `.htaccess` files deny direct HTTP access to:

- `includes/`
- `templates/`
- `database/`

The uploads directory allows images but denies PHP execution and directory
listing. If the server has `AllowOverride` disabled, the included PHP files also
check `defined('BLOG_BOOTSTRAP')` and exit when accessed directly.

## 6. Tests

The dependency-free test harness uses plain PHP and a disposable `week9_test`
database:

```bash
bash tests/setup_test_db.sh
php tests/run.php
```

See `tests/manual-checklist.md` for the full manual verification checklist.

## Notes

- The blog reuses `includes/DatabaseConnection.php`; credentials are not
  duplicated.
- Uploaded image files live in `uploads/`; database rows store their relative
  paths.
- If `mod_rewrite` is unavailable, the blog still works because it uses plain
  PHP page URLs (no routing).
