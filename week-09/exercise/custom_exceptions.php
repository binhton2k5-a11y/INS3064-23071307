<?php
/**
 * INS3064 - Week 09 - Exercise B: Custom Exceptions (ValidationException & DatabaseException)
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 */

class ValidationException extends Exception
{
    private array $errors;

    public function __construct(array $errors, string $message = 'Validation failed.')
    {
        parent::__construct($message);
        $this->errors = $errors;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}

class DatabaseException extends Exception
{
    private string $query;

    public function __construct(string $message, string $query)
    {
        parent::__construct($message);
        $this->query = $query;
    }

    public function getQuery(): string
    {
        return $this->query;
    }
}

class UserRegistrationController
{
    public function validate(array $data): void
    {
        $errors = [];
        $username = trim((string) ($data['username'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');

        if ($username === '' || strlen($username) < 3) {
            $errors['username'] = 'Username must be at least 3 characters.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }

        if ($errors !== []) {
            throw new ValidationException($errors);
        }
    }

    public function saveToDatabase(array $data): void
    {
        $username = trim((string) ($data['username'] ?? ''));
        $sql = 'INSERT INTO users (username, email, password_hash) VALUES (:username, :email, :hash)';
        if (str_starts_with($username, 'db_error_')) {
            throw new DatabaseException('Simulated database insert failure.', $sql);
        }
    }

    public function register(array $data): string
    {
        $this->validate($data);
        $this->saveToDatabase($data);
        $username = trim((string) $data['username']);
        return "Account '{$username}' created successfully!";
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$username = trim((string) ($_POST['username'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$result = '';
$validationErrors = [];
$dbError = '';
$dbQuery = '';
$genericError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new UserRegistrationController();
    try {
        $result = $controller->register($_POST);
    } catch (ValidationException $ex) {
        $validationErrors = $ex->getErrors();
    } catch (DatabaseException $ex) {
        $dbError = $ex->getMessage();
        $dbQuery = $ex->getQuery();
    } catch (Exception $ex) {
        $genericError = 'Unexpected error: ' . $ex->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Exceptions | Week 09 Exercise B</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f6f4; color: #20312e; margin: 0; padding: 32px 16px; }
        main { max-width: 580px; margin: 0 auto; background: #fff; border: 1px solid #d7e3df; border-radius: 10px; padding: 26px; }
        h1 { color: #145a50; margin-top: 0; }
        .field { margin-bottom: 14px; }
        label { display: block; font-weight: 700; margin-bottom: 6px; }
        input { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #bdcbc6; border-radius: 6px; font: inherit; }
        button { padding: 10px 20px; border: 0; border-radius: 6px; background: #145a50; color: #fff; font-weight: 700; cursor: pointer; }
        .panel { padding: 14px; border-radius: 8px; margin-bottom: 16px; }
        .success { background: #e8f7ee; border: 1px solid #86c7a0; color: #125335; }
        .warn { background: #fff8e6; border: 1px solid #e6c675; color: #7a5400; }
        .error { background: #fdecec; border: 1px solid #e6a8a8; color: #9c1c1c; }
        footer { margin-top: 20px; text-align: center; color: #5d6d68; font-size: 0.85rem; }
    </style>
</head>
<body>
    <main>
        <h1>Custom Exception Handling</h1>
        <p style="font-size:0.88rem;color:#5d6d68;">Submit empty fields for <code>ValidationException</code> or username <code>db_error_test</code> for <code>DatabaseException</code>.</p>

        <?php if ($result !== ''): ?>
            <div class="panel success"><?= e($result) ?></div>
        <?php endif; ?>

        <?php if ($validationErrors !== []): ?>
            <div class="panel warn">
                <strong>ValidationException caught:</strong>
                <ul>
                    <?php foreach ($validationErrors as $field => $msg): ?>
                        <li><strong><?= e($field) ?>:</strong> <?= e($msg) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($dbError !== ''): ?>
            <div class="panel error">
                <strong>DatabaseException caught:</strong> <?= e($dbError) ?><br>
                <small>Logged SQL query: <code><?= e($dbQuery) ?></code></small>
            </div>
        <?php endif; ?>

        <?php if ($genericError !== ''): ?>
            <div class="panel error"><?= e($genericError) ?></div>
        <?php endif; ?>

        <form method="post" action="custom_exceptions.php" novalidate>
            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="<?= e($username) ?>">
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="<?= e($email) ?>">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password">
            </div>
            <button type="submit">Submit</button>
        </form>

        <footer>INS3064 &middot; Week 09 Exercise B &middot; Hoang Hoa Binh (23071307)</footer>
    </main>
</body>
</html>
