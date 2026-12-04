# Test Results

**Environment:** ddev with Apache-FPM, PHP 8.4.28, MariaDB 11.8.10, and the
`week9` / `week9_test` databases.

**Automated command:**

```bash
ddev mysql -uroot -proot -e "DROP DATABASE IF EXISTS week9_test; CREATE DATABASE week9_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
ddev mysql -uroot -proot week9_test < database/blog_schema.sql
ddev exec env BLOG_TEST_DSN='mysql:host=db;dbname=week9_test;charset=utf8mb4' BLOG_TEST_USER=root BLOG_TEST_PASS=root php tests/run.php
```

**Result:** 55 automated tests passed, 0 failed. Manual tests were run against
`https://coursework.ddev.site` with ddev Mailpit.

## Automated tests

| test_id | what is being tested | how | test data used | expected result | actual result | pass/fail |
|---|---|---|---|---|---|---|
| U01 | Valid image upload | Unit test `tests/Unit/UploadTest.php` | 1×1 PNG, `x.png`, temp upload dir | No errors; one random `uploads/*.png`; file exists | All assertions passed | PASS |
| U02 | Malicious/oversized uploads rejected | Unit test | PHP file, SVG, text named `.png`, 5 MB + 1 byte | Errors returned; no file stored | All assertions passed | PASS |
| U03 | Uploaded file deletion | Unit test | Stored PNG, then `delete_uploaded_file()` | File no longer exists | All assertions passed | PASS |
| U04 | CSRF token stability and field | Unit test `tests/Unit/AuthTest.php` | Empty session, two token calls | 64-char token; same value; hidden `csrf_token` field | All assertions passed | PASS |
| U05 | Valid CSRF verification | Unit test | Session token `abc123`, POST token `abc123` | No error/exit | All assertions passed | PASS |
| U06 | Flash messages are one-time | Unit test | `flash('success','Saved')` | First read returns message; second returns `null` | All assertions passed | PASS |
| U07 | Login/logout session updates | Unit test | `login_user(42)` then `logout_user()` | `user_id` set, then removed | All assertions passed | PASS |
| U08 | HTML escaping | Unit test `SupportTest.php` | `<b>"x"</b>` | `&lt;b&gt;&quot;x&quot;&lt;/b&gt;` | All assertions passed | PASS |
| U09 | Positive integer ID validation | Unit test | `5`, `0`, `-1`, `1.2`, `abc` | `5`; other values `null` | All assertions passed | PASS |
| U10 | Constant-time CSRF comparison | Unit test | `abc123`/`abc123`, `abc123`/`abc124`, `null` | `true`, `false`, `false` | All assertions passed | PASS |
| U11 | Registration validation | Unit test | Valid `alice_1`; invalid `a`, `bad`, `short`, mismatched confirm | Valid returns no errors; invalid fields flagged | All assertions passed | PASS |
| U12 | Article field limits and multibyte length | Unit test | 20,000 chars, 20,001 chars, 20,000 `é`, title `Hi` | Body 20,000 accepted; 20,001 rejected; title rejected | All assertions passed | PASS |
| U13 | Comment length limits | Unit test | `Nice`, empty, 2,000 chars, 2,001 chars | Valid, invalid, valid, invalid | All assertions passed | PASS |
| U14 | Owner/admin/guest permissions | Unit test | Article owner 7; users 7, 9 (admin); commenter 3; article owner 7 | Owner/admin true; others false | All assertions passed | PASS |
| U15 | Page normalization and snippet | Unit test | `null`, `0`, `3`, `abc`; 300-char body | `1`, `1`, `3`, `1`; snippet length 200 | All assertions passed | PASS |
| U16 | POST method detection | Unit test | `POST`, `post`, `GET` | `true`, `true`, `false` | All assertions passed | PASS |
| U17 | Profile validation | Unit test | `Alice`/empty bio, 1-char name, empty name, 1,001-char bio | Valid, valid, name error, bio error | All assertions passed | PASS |
| U18 | Password-change validation | Unit test | Valid trio, empty current, short new, mismatched confirm | Valid, current error, length error, confirm error | All assertions passed | PASS |
| U19 | Contact validation | Unit test | Valid message; empty name; bad email; 2-char subject; 5-char message | Valid; each invalid field flagged | All assertions passed | PASS |
| U20 | Guest layout and escaping | Unit test `TemplateTest.php` | Title `<script>x</script>`, output, guest user | Escaped title; login/register links; no admin link | All assertions passed | PASS |
| U21 | Admin layout | Unit test | Admin user `root` | Admin link, logout form, username shown | All assertions passed | PASS |
| U22 | Error template escaping | Unit test | 404, message `<b>Missing</b>` | Escaped message and `404` shown | All assertions passed | PASS |
| U23 | Article list rendering | Unit test | Title `<b>T</b>`, body `<script>x</script>`, 12 items/page 1 of 2 | Escaped title; no raw script; next-page link | All assertions passed | PASS |
| U24 | Article view rendering | Unit test | Body with newline; image `uploads/x.png`; alt `<alt>`; guest | Newline converted to `<br>`; image and escaped alt shown | All assertions passed | PASS |
| U25 | Auth form repopulation | Unit test | Error `Invalid <username>`; old `<script>` | Escaped error/value; password confirmation field | All assertions passed | PASS |
| U26 | Article form rendering | Unit test | Error `Bad <title>`; old `<script>`; create mode | Escaped values; CSRF field | All assertions passed | PASS |
| U27 | Admin users table | Unit test | Username `<b>bob</b>`, role controls | Escaped username; role select; delete action | All assertions passed | PASS |
| U28 | Admin dashboard | Unit test | Counts 2/3/4/5; article `<b>A</b>`; comment `<script>`; title `<i>T</i>` | Counts shown; all values escaped | All assertions passed | PASS |
| U29 | Admin article/comment tables | Unit test | Title `<b>Title</b>`, author `<i>alice</i>`, comment `<script>` | All values escaped | All assertions passed | PASS |
| U30 | Public profile | Unit test | Display `<b>Alice</b>`, bio `<script>`, article `<b>Post</b>` | Escaped values; no edit form | All assertions passed | PASS |
| U31 | Owner profile view | Unit test | `isOwner = true`, profile Alice | Edit-profile link; no inline edit form | All assertions passed | PASS |
| U32 | Edit-profile form | Unit test | Profile Alice, empty errors | Display-name/password forms; readonly identity; CSRF | All assertions passed | PASS |
| U33 | Contact form template | Unit test | Error `Bad <email>`; old `<b>Alice</b>` | Escaped values; CSRF; honeypot; `contact.php` action | All assertions passed | PASS |
| U34 | Search form and query preservation | Unit test | Search `calm & focus`; one article; 3 pages | Escaped query; `q=` retained in pagination; empty state | All assertions passed | PASS |
| U35 | Article owner action grouping | Unit test | Owner user 1; article user 1 | `article-actions`, edit/delete, comment form | All assertions passed | PASS |
| I01 | User creation and login lookup | Integration `DatabaseTest.php` | `alice` / `alice@example.com` / `secret123` | ID returned; lookup by username and email | All assertions passed | PASS |
| I02 | Duplicate username/email pre-check | Integration | `alice`, `other@example.com` | Correct per-field booleans | All assertions passed | PASS |
| I03 | Duplicate username constraint | Integration | Insert `alice` twice | `PDOException` | All assertions passed | PASS |
| I04 | Role changes and admin count | Integration | Promote `alice`, then demote | `admin` count 1, then 0; role updated | All assertions passed | PASS |
| I05 | Article pagination | Integration | 12 articles, 10 per page | Total 12, 2 pages, 10 then 2 items; page 99 clamps to 2 | All assertions passed | PASS |
| I06 | Article author/thumbnail join | Integration | One article, one image | Author name/email and thumbnail path returned | All assertions passed | PASS |
| I07 | Image ordering and paths | Integration | Images `a.png`, `b.png` | Ordered image rows and paths | All assertions passed | PASS |
| I08 | Comment author/ownership join | Integration | Author + commenter | Correct `author_name` and `article_user_id` | All assertions passed | PASS |
| I09 | Article delete cascade | Integration | Article + comment + image | Comments and images removed | All assertions passed | PASS |
| I10 | Admin list counts | Integration | One user/article/comment/image | Counts and aggregate rows correct | All assertions passed | PASS |
| I11 | Latest article/comment ordering | Integration | Two articles/comments | Newest first | All assertions passed | PASS |
| I12 | User delete cascade and image paths | Integration | User + article + comment + image | Paths listed; all rows removed | All assertions passed | PASS |
| I13 | Delete one comment | Integration | `First`, `Second` comments | Only `First` removed | All assertions passed | PASS |
| I14 | Display-name default | Integration | Create `alice` | `display_name` is `alice` | All assertions passed | PASS |
| I15 | Profile update | Integration | `Alice Hart`, bio text | Display name/bio updated; username/email unchanged | All assertions passed | PASS |
| I16 | Password update | Integration | Old and new password hashes | New password verifies; old fails | All assertions passed | PASS |
| I17 | Articles by user | Integration | Alice 2 articles, Ben 1 | Only Alice's 2 returned; counts correct | All assertions passed | PASS |
| I18 | Search by title/username/display name | Integration | `calm`, `alice`, `Alice Hart`, `CALM`, no match | 1, 1, 1, 1, 0 results respectively | All assertions passed | PASS |
| I19 | Current user/admin role | Integration | Session user `admin1`, role admin | User loaded; `is_admin()` true | All assertions passed | PASS |
| I20 | Deleted-user session | Integration | Session `user_id = 999` | `is_logged_in()` false; session ID cleared | All assertions passed | PASS |

## Manual/HTTP tests

| test_id | what is being tested | how | test data used | expected result | actual result | pass/fail |
|---|---|---|---|---|---|---|
| M01 | Blog is the landing page | `curl -k https://coursework.ddev.site/` | Root URL | 200; Greenwich Blog content | 200; Greenwich Blog shown | PASS |
| M02 | Invalid registration | POST `register.php` with invalid fields | `name`/`email` invalid, short password | 422; field errors shown | 422; errors shown | PASS |
| M03 | Valid registration | POST `register.php` | New user, valid email, `secret123` | 302; logged-in navigation | 302; user logged in | PASS |
| M04 | Duplicate registration | POST existing username/email | `bob` / `bob@example.com` | 422; friendly duplicate message | 422; “already taken/registered” | PASS |
| M05 | Wrong login | POST `login.php` | `bob` / `wrong` | 422; generic error | 422; generic error | PASS |
| M06 | Correct login and logout | POST login, then logout | `bob` / `secret123`; CSRF token | 302; logged in; guest nav after logout | 302; logged in; guest nav restored | PASS |
| M07 | Guest protection | GET `write.php` without session | No cookie | 302 to `login.php` | 302 to `login.php` | PASS |
| M08 | Create article with image | POST `write.php` multipart | Title `Uploaded post`, body, valid PNG | 302 to article; image shown | 302; article and image shown | PASS |
| M09 | Five images accepted, six rejected | POST `write.php` with 5/6 PNGs | Title `Five image post` | 5 images; 6-file request 422 | 5 images; 6th request 422 | PASS |
| M10 | PHP upload rejected | POST `write.php` | `bad.php` as `image/png` | 422; “only JPEG…” | 422; rejection message | PASS |
| M11 | Edit article | POST `edit-article.php` | Title `Uploaded post edited`, body `Edited body` | 302; updated content shown | 302; updated content shown | PASS |
| M12 | Non-owner denied; admin allowed | GET/POST edit/delete | Carol edits Alice's article; carol admin | Non-owner 403; admin 200/302 | 403; admin edit 200 and delete 302 | PASS |
| M13 | Comment permissions | POST comments/deletes | Bob comments; guest; Dave; Bob; admin | Guest prompt; post 302; invalid 422; unrelated delete 403; owner/admin delete 302 | All matched | PASS |
| M14 | Admin pages and safeguards | HTTP as normal/admin users | Bob/Dave vs carol admin; self actions | Non-admin 403; admin 200; self blocked; user delete cascades | 403/200/302; self protected; user data removed | PASS |
| M15 | Profile flow | HTTP as guest/owner/other | Alice profile; edit name/bio/password | Public 200; owner edit; read-only identity; 302 updates; guest 302; non-owner 403 | All matched | PASS |
| M16 | Search | GET `blog.php?q=...` | `calm`, `alice`, `Alice Hart`, `zzzzzz`, `<script>` | Matching results; no-result state; escaped input | All matched; 7 results for `alice`/`Alice Hart` | PASS |
| M17 | Pagination | GET `blog.php?page=...` | Page 2; `abc`; `q=a` | 200; page 2 of 3; invalid -> page 1; `q` preserved | All matched | PASS |
| M18 | Contact email delivered to Mailpit | POST `contact.php` | `visitor@example.com`, subject/message | 302; Mailpit message to `admin@example.com`; `Reply-To` visitor | 302; Mailpit captured correctly | PASS |
| M19 | Contact validation and abuse controls | POST invalid, no CSRF, duplicate, honeypot | Empty/bad fields; missing token; second send; `website` filled | 422; 419; 429; 302 with no extra mail | All matched; mail count stayed 1 | PASS |
| M20 | Direct-access protection | GET protected paths | `includes/`, `templates/`, `database/`, `uploads/`, `uploads/probe.php` | 403 | All returned 403 | PASS |
| M21 | Session cookie flags | `curl -i` login page | Fresh request | `HttpOnly; SameSite=Lax` | Present | PASS |
| M22 | Request-level error boundary | Drop `articles`, GET `blog.php` | `display_errors=1` | 500; generic message; no SQL/path | 500; “A server error occurred.” | PASS |
| M23 | Legacy include casing fix | `php -r` include from root/admin | `DatabaseFunctions.php` | Functions load from both paths | Both loaded successfully | PASS |
| M24 | Navigation/action layout | HTTP with seed user | Root, article page, comment form | Contact nav; edit/delete row; button below textarea | All matched | PASS |
| M25 | Full automated suite | `php tests/run.php` via ddev | `week9_test` schema | 55 passed, 0 failed | 55 passed, 0 failed | PASS |

## Summary

| Category | Total | Passed | Failed |
|---|---:|---:|---:|
| Automated unit/integration tests | 55 | 55 | 0 |
| Manual/HTTP tests | 25 | 25 | 0 |
| **Total** | **80** | **80** | **0** |
