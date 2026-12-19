<?php
/**
 * INS3064 - Week 08 - Exercise A: PHP Form Review (Registration Form)
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 * Description: Self-processing registration form reviewing validation rules for
 *              Name, Email, Age, and Gender with sticky values and XSS escaping.
 */

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$values = ['name' => '', 'email' => '', 'age' => '', 'gender' => ''];
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    foreach (array_keys($values) as $field) {
        $values[$field] = isset($_POST[$field]) && is_string($_POST[$field]) ? trim($_POST[$field]) : '';
    }

    // Name: Required, 2-50 characters, letters and spaces only
    if ($values['name'] === '') {
        $errors[] = 'Name is required.';
    } elseif (strlen($values['name']) < 2 || strlen($values['name']) > 50) {
        $errors[] = 'Name must be between 2 and 50 characters.';
    } elseif (!preg_match('/^[A-Za-z ]+$/', $values['name'])) {
        $errors[] = 'Name must contain letters and spaces only.';
    }

    // Email: Required, valid format
    if ($values['email'] === '') {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    // Age: Required, integer between 18 and 100
    if ($values['age'] === '') {
        $errors[] = 'Age is required.';
    } elseif (filter_var($values['age'], FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Age must be a number (integer).';
    } else {
        $ageInt = (int) $values['age'];
        if ($ageInt < 18 || $ageInt > 100) {
            $errors[] = 'Age must be between 18 and 100.';
        }
    }

    // Gender: Required, male / female / other
    if (!in_array($values['gender'], ['male', 'female', 'other'], true)) {
        $errors[] = 'Please select a valid gender (male, female, or other).';
    }

    if ($errors === []) {
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Midterm Review — Registration Form | Week 08</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f6f4; color: #20312e; margin: 0; padding: 32px 16px; }
        main { max-width: 560px; margin: 0 auto; background: #fff; border: 1px solid #d7e3df; border-radius: 10px; padding: 26px; }
        h1 { color: #145a50; margin-top: 0; }
        .field { margin-bottom: 15px; }
        label { display: block; font-weight: 700; margin-bottom: 6px; }
        input[type=text], input[type=email], select { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #bdcbc6; border-radius: 6px; font: inherit; }
        button { padding: 10px 20px; border: 0; border-radius: 6px; background: #145a50; color: #fff; font-weight: 700; cursor: pointer; }
        .errors { background: #fdecec; border: 1px solid #e6a8a8; color: #9c1c1c; padding: 14px 18px; border-radius: 8px; margin-bottom: 16px; }
        .success { background: #e8f7ee; border: 1px solid #86c7a0; color: #125335; padding: 16px 18px; border-radius: 8px; margin-bottom: 16px; }
        footer { margin-top: 22px; text-align: center; color: #5d6d68; font-size: 0.85rem; }
    </style>
</head>
<body>
    <main>
        <h1>Midterm Review: Registration Form</h1>

        <?php if ($success): ?>
            <div class="success">
                <strong>Registration successful!</strong>
                <p><strong>Name:</strong> <?= e($values['name']) ?><br>
                   <strong>Email:</strong> <?= e($values['email']) ?><br>
                   <strong>Age:</strong> <?= e($values['age']) ?><br>
                   <strong>Gender:</strong> <?= e(ucfirst($values['gender'])) ?></p>
            </div>
        <?php endif; ?>

        <?php if ($errors !== []): ?>
            <div class="errors">
                <strong>Validation errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <div class="field">
                <label for="name">Full Name (2–50 letters &amp; spaces)</label>
                <input id="name" name="name" type="text" value="<?= e($values['name']) ?>">
            </div>
            <div class="field">
                <label for="email">Email Address</label>
                <input id="email" name="email" type="email" value="<?= e($values['email']) ?>">
            </div>
            <div class="field">
                <label for="age">Age (18–100)</label>
                <input id="age" name="age" type="text" value="<?= e($values['age']) ?>">
            </div>
            <div class="field">
                <label for="gender">Gender</label>
                <select id="gender" name="gender">
                    <option value="">-- Select Gender --</option>
                    <option value="male" <?= $values['gender'] === 'male' ? 'selected' : '' ?>>Male</option>
                    <option value="female" <?= $values['gender'] === 'female' ? 'selected' : '' ?>>Female</option>
                    <option value="other" <?= $values['gender'] === 'other' ? 'selected' : '' ?>>Other</option>
                </select>
            </div>
            <button type="submit" name="register" value="1">Register</button>
        </form>

        <footer>INS3064 &middot; Week 08 Exercise A &middot; Hoang Hoa Binh (23071307)</footer>
    </main>
</body>
</html>
