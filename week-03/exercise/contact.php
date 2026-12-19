<?php
/**
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 * Assignment: Week 03 - Exercise A: Contact Form
 * Description: Self-submitting POST contact form with server-side validation,
 *              sticky inputs, and XSS protection via htmlspecialchars().
 */

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$values = ['name' => '', 'email' => '', 'phone' => '', 'message' => ''];
$errors = [];
$submitted = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($values) as $field) {
        $values[$field] = isset($_POST[$field]) && is_string($_POST[$field]) ? trim($_POST[$field]) : '';
    }

    if ($values['name'] === '' || strlen($values['name']) < 2) {
        $errors['name'] = 'Full name is required (at least 2 characters).';
    }
    if ($values['email'] === '' || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if ($values['phone'] === '' || !preg_match('/^[0-9]{10,11}$/', $values['phone'])) {
        $errors['phone'] = 'Phone number must be 10 to 11 digits (numbers only).';
    }
    if ($values['message'] === '' || strlen($values['message']) < 10) {
        $errors['message'] = 'Message is required (at least 10 characters).';
    }

    if ($errors === []) {
        $submitted = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form | Week 03 Exercise A</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f6f4; color: #20312e; margin: 0; padding: 32px 16px; }
        main { max-width: 640px; margin: 0 auto; background: #fff; border: 1px solid #d7e3df; border-radius: 10px; padding: 26px; }
        h1 { color: #145a50; margin-top: 0; }
        .field { margin-bottom: 16px; }
        label { display: block; font-weight: 700; margin-bottom: 6px; }
        input, textarea { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #bdcbc6; border-radius: 6px; font: inherit; }
        button { padding: 10px 20px; border: 0; border-radius: 6px; background: #145a50; color: #fff; font-weight: 700; cursor: pointer; }
        .errors { background: #fdecec; border: 1px solid #e6a8a8; color: #9c1c1c; padding: 14px 18px; border-radius: 8px; margin-bottom: 18px; }
        .success { background: #e8f7ee; border: 1px solid #86c7a0; color: #125335; padding: 16px 18px; border-radius: 8px; margin-bottom: 18px; }
        footer { margin-top: 22px; text-align: center; color: #5d6d68; font-size: 0.85rem; }
    </style>
</head>
<body>
    <main>
        <h1>Contact Us</h1>

        <?php if ($submitted): ?>
            <div class="success">
                <strong>Message received successfully!</strong>
                <p><strong>Name:</strong> <?= e($values['name']) ?><br>
                   <strong>Email:</strong> <?= e($values['email']) ?><br>
                   <strong>Phone:</strong> <?= e($values['phone']) ?><br>
                   <strong>Message:</strong> <?= nl2br(e($values['message'])) ?></p>
            </div>
        <?php endif; ?>

        <?php if ($errors !== []): ?>
            <div class="errors">
                <strong>Please fix the following errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="contact.php" novalidate>
            <div class="field">
                <label for="name">Full Name</label>
                <input id="name" name="name" type="text" value="<?= e($values['name']) ?>" required>
            </div>
            <div class="field">
                <label for="email">Email Address</label>
                <input id="email" name="email" type="email" value="<?= e($values['email']) ?>" required>
            </div>
            <div class="field">
                <label for="phone">Phone Number (10–11 digits)</label>
                <input id="phone" name="phone" type="text" value="<?= e($values['phone']) ?>" placeholder="e.g. 0912345678" required>
            </div>
            <div class="field">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="4" required><?= e($values['message']) ?></textarea>
            </div>
            <button type="submit">Send Message</button>
        </form>

        <footer>INS3064 &middot; Week 03 Exercise A &middot; Hoang Hoa Binh (23071307)</footer>
    </main>
</body>
</html>
