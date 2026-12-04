# Blog Platform — Manual QA Checklist

Run against a local PHP/Apache/MySQL stack with the `week9` schema imported and
`uploads/` writable. Mark each item pass/fail and note the environment.

## Navigation

- [ ] `blog.php` returns 200 and lists articles.
- [ ] `blog.php?page=2` shows the next page when more than 10 articles exist.
- [ ] `blog.php?page=abc` falls back to page 1.
- [ ] `article.php?id={valid}` returns 200.
- [ ] `article.php?id=999` and `article.php?id=abc` return 404.

## Authentication

- [ ] `register.php` with invalid username/email/password shows errors and keeps old values.
- [ ] Valid registration logs the user in and redirects to `blog.php`.
- [ ] Duplicate username/email shows a friendly error, never raw SQL.
- [ ] Wrong password shows a generic error.
- [ ] Correct login works; the nav shows the username and Logout.
- [ ] Logout returns to guest navigation.
- [ ] Guest visiting `write.php` is redirected to `login.php`.
- [ ] CSRF: POSTing login/register/logout without a token returns 419.

## Articles

- [ ] Create an article with no image.
- [ ] Create an article with one image.
- [ ] Create an article with five images.
- [ ] A sixth image is rejected with a clear error.
- [ ] Edit title/body; changes appear on the article page.
- [ ] Remove an existing image during edit; the row and file are gone.
- [ ] Add a new image during edit.
- [ ] Delete an article; its comments/images disappear and files are unlinked.
- [ ] A non-author cannot edit or delete another user's article (403).
- [ ] An admin can edit or delete any article.

## Comments

- [ ] Guest sees a login prompt instead of the comment form.
- [ ] Logged-in user posts a comment; it appears immediately, escaped.
- [ ] Empty and 2,001-character comments return 422 with an error.
- [ ] Commenter can delete their own comment.
- [ ] Article author can delete comments on their article.
- [ ] Admin can delete any comment.
- [ ] An unrelated user cannot delete someone else's comment (403).

## Search

- [ ] The Articles page shows a minimal search box.
- [ ] Search matches article titles, usernames, and display names.
- [ ] Search is case-insensitive and supports partial matches.
- [ ] No-result search shows a clear empty state and a clear link.
- [ ] Pagination links preserve the search query.
- [ ] Search input is escaped when reflected on the page.

## Admin

- [ ] Non-admin gets 403 on `admin.php`, `admin-users.php`, `admin-articles.php`, `admin-comments.php`.
- [ ] Admin sees counts and recent activity on the dashboard.
- [ ] Promote a user to admin; access changes after refresh.
- [ ] Demote an admin back to user.
- [ ] Admin cannot demote or delete their own account.
- [ ] The last admin cannot be removed.
- [ ] Deleting a user removes their articles, comments, and uploaded image files.
- [ ] Admin can delete any article or comment.

## Profiles

- [ ] `profile.php?id=N` shows display name, username, bio, join date, and authored articles publicly.
- [ ] Author names on the article list, article page, and comments link to profiles.
- [ ] A logged-in user opening `profile.php` sees their own profile.
- [ ] The profile page shows an **Edit profile** button for the owner.
- [ ] The button opens `edit-profile.php`, which contains the edit forms.
- [ ] The owner can update display name and bio.
- [ ] Username and email are visible but read-only; neither changes after saving.
- [ ] The owner can change password with the current password.
- [ ] A wrong current password is rejected.
- [ ] A non-owner receives 403 when posting profile edits.
- [ ] A guest is redirected to login when trying to edit.

## Contact

- [ ] `contact.php` shows the name, email, subject, and message form publicly.
- [ ] Logged-in users get their name/email prefilled.
- [ ] A valid submission redirects with a success message.
- [ ] The message appears in Mailpit addressed to `CONTACT_ADMIN_EMAIL` with the visitor as `Reply-To`.
- [ ] Invalid fields return 422 with errors.
- [ ] Missing/invalid CSRF returns 419.
- [ ] Filling the hidden `website` honeypot does not send an email.
- [ ] A second submission within one minute returns 429.

## Security

- [ ] Title/body/comment containing `<script>alert(1)</script>` renders as text, not script.
- [ ] POST without/with an invalid CSRF token returns 419.
- [ ] GET on `logout.php`, `delete-article.php`, `add-comment.php`, `delete-comment.php` returns 405.
- [ ] Uploading a `.php`, `.svg`, fake image, or file over 5 MB is rejected.
- [ ] Manipulating article/comment/user ids in URLs returns 404/403, not another user's data.
- [ ] Direct requests to `includes/blog_bootstrap.php`, `templates/blog_layout.html.php`, and `database/blog_schema.sql` return 403 (requires Apache `.htaccess` support).
- [ ] Stopping MySQL produces a generic 500 page, not SQL details.
- [ ] Session cookie is `HttpOnly` and `SameSite=Lax`.

## Regression

- [ ] `index.php` still renders the old IJDB home page.
- [ ] `jokes.php` behaves correctly after the include-casing fix.
- [ ] `admin/jokes.php` and `admin/cats.php` behave correctly after the include-casing fix.
- [ ] Legacy changes are limited to the three include-casing fixes.
