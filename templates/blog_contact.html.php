<?php defined('BLOG_BOOTSTRAP') || exit; ?>
<h2>Contact</h2>
<p class="contact-intro">Send a message to the Greenwich Blog admin. Your email address is used only to reply to you.</p>

<?php if (!empty($errors)): ?>
    <div class="errors">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="contact.php" method="post" class="contact-form">
    <?= csrf_field() ?>

    <label for="contact_name">Your name</label>
    <input type="text" id="contact_name" name="name" value="<?= e($old['name'] ?? '') ?>" maxlength="100" required>

    <label for="contact_email">Your email</label>
    <input type="email" id="contact_email" name="email" value="<?= e($old['email'] ?? '') ?>" maxlength="255" required>

    <label for="contact_subject">Subject</label>
    <input type="text" id="contact_subject" name="subject" value="<?= e($old['subject'] ?? '') ?>" maxlength="150" required>

    <label for="contact_message">Message</label>
    <textarea id="contact_message" name="message" rows="8" maxlength="5000" required><?= e($old['message'] ?? '') ?></textarea>

    <div class="hp-field" aria-hidden="true">
        <label for="contact_website">Website</label>
        <input type="text" id="contact_website" name="website" tabindex="-1" autocomplete="off">
    </div>

    <div class="form-actions">
        <button type="submit">Send message</button>
    </div>
</form>
