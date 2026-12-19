<?php
/**
 * INS3064 - Week 03 - Homework 03: Step 1 - Registration Form
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 * Description: Collects and validates user registration details on the server side,
 *              stores valid data in the session, and redirects to survey.php.
 */

session_start();

/**
 * Escape text safely for HTML output to prevent XSS.
 */
function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$errors = [];
$registrationValues = [
    'name' => $_SESSION['registration']['name'] ?? '',
    'email' => $_SESSION['registration']['email'] ?? '',
    'age' => isset($_SESSION['registration']['age']) ? (string) $_SESSION['registration']['age'] : '',
    'gender' => $_SESSION['registration']['gender'] ?? '',
];

// Validate registration submission on POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($registrationValues) as $field) {
        $posted = $_POST[$field] ?? '';
        $registrationValues[$field] = is_string($posted) ? trim($posted) : '';
    }

    $passwordInput = $_POST['password'] ?? '';
    $password = is_string($passwordInput) ? $passwordInput : '';
    $confirmInput = $_POST['confirm_password'] ?? '';
    $confirmPassword = is_string($confirmInput) ? $confirmInput : '';

    if ($registrationValues['name'] === '') {
        $errors['name'] = 'Please enter your full name.';
    }

    if ($registrationValues['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (!filter_var($registrationValues['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    $passwordLength = preg_match_all('/./us', $password);
    if ($passwordLength === false || $passwordLength < 6) {
        $errors['password'] = 'Password must contain at least 6 characters.';
    }

    if ($confirmPassword !== $password) {
        $errors['confirm_password'] = 'The passwords do not match.';
    }

    $age = filter_var($registrationValues['age'], FILTER_VALIDATE_INT);
    if ($registrationValues['age'] === '' || $age === false || $age < 10 || $age > 100) {
        $errors['age'] = 'Age must be a whole number from 10 to 100.';
    }

    if (!in_array($registrationValues['gender'], ['Male', 'Female', 'Other'], true)) {
        $errors['gender'] = 'Please select a gender.';
    }

    // Store validated registration data (excluding plaintext password) and move to Step 2
    if ($errors === []) {
        $_SESSION['registration'] = [
            'name' => $registrationValues['name'],
            'email' => $registrationValues['email'],
            'age' => $age,
            'gender' => $registrationValues['gender'],
        ];
        unset($_SESSION['survey']);
        header('Location: survey.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration | Homework 03</title>
    <style>
        :root { font-family: Arial, sans-serif; color: #20312e; background: #f2f6f4; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 36px 16px; }
        main { width: min(100%, 720px); margin: 0 auto; }
        .eyebrow { margin: 0 0 8px; color: #39776b; font-size: .78rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        h1 { margin: 0; color: #174f45; font-size: 2rem; }
        .intro { margin: 10px 0 24px; color: #5d6d68; line-height: 1.55; }
        .panel { padding: 26px; border: 1px solid #d7e3df; border-radius: 8px; background: #fff; box-shadow: 0 12px 32px #183d3210; }
        .progress { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; color: #6a7975; font-size: .84rem; }
        .progress span { padding: 7px 11px; border: 1px solid #d9e2df; border-radius: 4px; }
        .progress .active { border-color: #24695b; background: #e8f3ef; color: #174f45; font-weight: 700; }
        .field { margin: 0 0 19px; }
        label, legend { display: block; margin-bottom: 8px; font-size: .95rem; font-weight: 700; }
        input[type=text], input[type=email], input[type=password], input[type=number] {
            width: 100%; min-height: 43px; padding: 9px 11px; border: 1px solid #bdcbc6; border-radius: 4px; background: #fff; color: #20312e; font: inherit;
        }
        input:focus { outline: 3px solid #a8d5c7; border-color: #24695b; }
        fieldset { margin: 0; padding: 0; border: 0; }
        .choices { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }
        .choices label { display: flex; align-items: center; gap: 9px; margin: 0; padding: 11px; border: 1px solid #d7e3df; border-radius: 4px; font-weight: 400; cursor: pointer; }
        .choices input { accent-color: #24695b; }
        .error { display: block; margin-top: 6px; color: #b42318; font-size: .86rem; }
        .has-error input { border-color: #b42318; }
        button { min-height: 44px; margin-top: 8px; padding: 0 18px; border: 0; border-radius: 4px; background: #175b4e; color: #fff; font: inherit; font-weight: 700; cursor: pointer; }
        button:hover { background: #10483e; }
        footer { margin-top: 24px; text-align: center; color: #5d6d68; font-size: .84rem; }
        @media (max-width: 520px) {
            body { padding: 24px 12px; }
            .panel { padding: 19px; }
            h1 { font-size: 1.65rem; }
            .choices { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<main>
    <p class="eyebrow">Homework 03 &middot; Registration Workflow</p>
    <h1>Create your registration</h1>
    <p class="intro">Enter your details to continue to the programming survey.</p>

    <div class="panel">
        <div class="progress">
            <span class="active">01 &middot; Register</span>
            <span>02 &middot; Survey</span>
            <span>03 &middot; Summary</span>
        </div>

        <form action="register.php" method="post" novalidate>
            <?php
            $fields = [
                ['name', 'Full Name', 'text'],
                ['email', 'Email', 'email'],
                ['password', 'Password', 'password'],
                ['confirm_password', 'Confirm Password', 'password'],
                ['age', 'Age', 'number'],
            ];
            foreach ($fields as [$id, $label, $type]):
                $value = $registrationValues[$id] ?? '';
            ?>
                <div class="field <?php echo isset($errors[$id]) ? 'has-error' : ''; ?>">
                    <label for="<?php echo $id; ?>"><?php echo $label; ?></label>
                    <input
                        id="<?php echo $id; ?>"
                        name="<?php echo $id; ?>"
                        type="<?php echo $type; ?>"
                        <?php if ($id !== 'password' && $id !== 'confirm_password'): ?>
                            value="<?php echo escapeHtml($value); ?>"
                        <?php endif; ?>
                        <?php if ($id === 'age'): ?>
                            min="10" max="100" step="1"
                        <?php endif; ?>
                        <?php if ($id === 'password' || $id === 'confirm_password'): ?>
                            minlength="6"
                        <?php endif; ?>
                        required
                    >
                    <?php if (isset($errors[$id])): ?>
                        <span class="error"><?php echo escapeHtml($errors[$id]); ?></span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <fieldset class="field">
                <legend>Gender</legend>
                <div class="choices">
                    <?php foreach (['Male', 'Female', 'Other'] as $gender): ?>
                        <label>
                            <input
                                type="radio"
                                name="gender"
                                value="<?php echo $gender; ?>"
                                <?php echo $registrationValues['gender'] === $gender ? 'checked' : ''; ?>
                                required
                            >
                            <?php echo $gender; ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['gender'])): ?>
                    <span class="error"><?php echo escapeHtml($errors['gender']); ?></span>
                <?php endif; ?>
            </fieldset>

            <button type="submit">Continue to survey</button>
        </form>
    </div>

    <footer>INS3064 &middot; Week 03 Homework 03 &middot; Hoang Hoa Binh (23071307)</footer>
</main>
</body>
</html>
