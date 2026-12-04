<?php defined('BLOG_BOOTSTRAP') || exit; ?>
<h2>Manage users</h2>
<p><a href="admin.php">Back to dashboard</a></p>

<table>
    <thead>
        <tr>
            <th>ID</th><th>Username</th><th>Email</th><th>Role</th>
            <th>Articles</th><th>Comments</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= (int) $user['id'] ?></td>
                <td><a href="profile.php?id=<?= (int) $user['id'] ?>"><?= e($user['username']) ?></a></td>
                <td><?= e($user['email']) ?></td>
                <td><?= e($user['role']) ?></td>
                <td><?= (int) $user['article_count'] ?></td>
                <td><?= (int) $user['comment_count'] ?></td>
                <td>
                    <form action="admin-users.php" method="post" class="action-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
                        <input type="hidden" name="action" value="role">
                        <select name="role">
                            <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>user</option>
                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                        </select>
                        <button type="submit">Save</button>
                    </form>
                    <form action="admin-users.php" method="post" class="action-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
                        <input type="hidden" name="action" value="delete">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
