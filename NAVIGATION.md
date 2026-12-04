# Navigation Diagram

The diagrams below use Mermaid, which renders directly on GitHub and many
Markdown viewers.

## Blog navigation

Solid arrows are normal links or form submissions. Dashed arrows are guards or
redirects.

```mermaid
flowchart TD
    Root["/"] -->|"DirectoryIndex blog.php"| Blog["blog.php<br/>Articles, search, pagination"]

    Blog -->|"article card"| Article["article.php?id=N"]
    Blog -->|"author link"| Profile["profile.php or<br/>profile.php?id=USER"]
    Blog --> Contact["contact.php"]
    Blog -->|"guest"| Login["login.php"]
    Blog -->|"guest"| Register["register.php"]
    Blog -->|"logged in"| Write["write.php"]
    Blog -->|"admin only"| Admin["admin.php"]
    Blog -->|"logged in"| OwnProfile["profile.php"]
    Blog -->|"logged in, POST"| Logout["logout.php"]

    Article -->|"author link"| Profile
    Article -->|"owner/admin"| EditArticle["edit-article.php?id=N"]
    Article -->|"owner/admin, POST"| DeleteArticle["delete-article.php"]
    Article -->|"logged in, POST"| AddComment["add-comment.php"]
    Article -->|"commenter/article owner/admin, POST"| DeleteComment["delete-comment.php"]
    Article -->|"guest comment prompt"| Login

    Profile -->|"owner"| EditProfile["edit-profile.php"]
    Profile -->|"article links"| Article
    EditProfile -->|"save profile/password"| Profile

    Write -->|"publish"| Article
    EditArticle -->|"save"| Article
    DeleteArticle -->|"success"| Blog
    AddComment -->|"success"| Article
    DeleteComment -->|"success"| Article

    Login -->|"success"| Blog
    Register -->|"success"| Blog
    Logout -->|"success"| Blog
    Contact -->|"PHP mail()"| AdminMail["CONTACT_ADMIN_EMAIL<br/>(Mailpit in ddev)"]

    Admin --> AdminUsers["admin-users.php"]
    Admin --> AdminArticles["admin-articles.php"]
    Admin --> AdminComments["admin-comments.php"]

    AdminUsers -->|"username link"| Profile
    AdminUsers -->|"promote/demote/delete, POST"| AdminUsers
    AdminArticles -->|"edit link"| EditArticle
    AdminArticles -->|"delete, POST"| DeleteArticle
    AdminComments -->|"delete, POST"| DeleteComment

    classDef public fill:#eff6ff,stroke:#1d4ed8,color:#0f172a;
    classDef user fill:#1d4ed8,stroke:#1d4ed8,color:#ffffff;
    classDef admin fill:#0b1f4b,stroke:#0b1f4b,color:#ffffff;
    classDef external fill:#ffffff,stroke:#64748b,color:#0f172a;

    class Root,Blog,Article,Profile,Contact,Login,Register public;
    class Write,OwnProfile,EditProfile,Logout,AddComment,DeleteComment user;
    class Admin,AdminUsers,AdminArticles,AdminComments,EditArticle,DeleteArticle admin;
    class AdminMail external;
```

## Navigation visibility

| Link / destination | Guest | Registered user | Admin |
|---|:---:|:---:|:---:|
| Articles (`blog.php`) | ✅ | ✅ | ✅ |
| Contact (`contact.php`) | ✅ | ✅ | ✅ |
| Article view (`article.php`) | ✅ | ✅ | ✅ |
| Public profile (`profile.php?id=N`) | ✅ | ✅ | ✅ |
| Login / Register | ✅ | — | — |
| Write (`write.php`) | ❌ | ✅ | ✅ |
| Own profile (`profile.php`) | ❌ | ✅ | ✅ |
| Logout | ❌ | ✅ | ✅ |
| Admin dashboard (`admin.php`) | ❌ | ❌ | ✅ |
| Edit profile (`edit-profile.php`) | ❌ | ✅ | ✅ |

## Guards and redirects

| Request | Condition | Result |
|---|---|---|
| `blog.php`, `article.php`, `profile.php?id=N`, `contact.php` | Public | Render |
| `profile.php` without `id` | Guest | Redirect to `login.php` |
| `profile.php` without `id` | Logged in | Own profile |
| `write.php`, `edit-article.php`, `delete-article.php`, `add-comment.php`, `delete-comment.php` | Guest | Redirect to `login.php` |
| `edit-profile.php` | Guest | Redirect to `login.php` |
| `edit-profile.php` | Logged in | Edit own profile |
| `article.php` edit/delete actions | Non-owner, non-admin | `403` |
| `admin.php`, `admin-users.php`, `admin-articles.php`, `admin-comments.php` | Non-admin | `403` |
| `login.php`, `register.php` | Already logged in | Redirect to `blog.php` |
| `logout.php` | GET | `405`; POST with CSRF logs out |
| `contact.php` | Any visitor | Validate, rate-limit, send email |
| Unknown/invalid article or profile ID | Any | `404` |

## Legacy IJDB navigation

The original app remains available separately. Its root URL is still
`index.php`; the new root `/` serves `blog.php`.

```mermaid
flowchart TD
    LegacyHome["index.php"] --> Jokes["jokes.php"]
    LegacyHome --> AdminJokes["admin/jokes.php"]
    AdminJokes --> AdminCats["admin/cats.php"]
    AdminJokes --> AddJoke["admin/addjoke.php"]
    AdminJokes --> EditJoke["admin/editjoke.php?id=N"]
    AdminJokes --> DeleteJoke["admin/deletejoke.php"]
    AdminCats --> AddCat["admin/addcat.php"]
    AdminCats --> EditCat["admin/editcat.php?id=N"]
    AdminCats --> DeleteCat["admin/deletecat.php"]
```

The legacy admin navigation also contains a placeholder **Manage Authors** link
(`#`) and a **Public Site** link back to the root.
