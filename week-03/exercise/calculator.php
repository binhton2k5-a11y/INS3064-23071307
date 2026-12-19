<?php
/**
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 * Assignment: Week 03 - Exercise B: Calculator Form
 * Description: Web-based calculator handling +, -, *, / via POST with numeric validation
 *              and division-by-zero protection.
 */

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$num1 = '';
$num2 = '';
$op = '+';
$error = '';
$equation = '';

$operations = [
    '+' => '+ (Addition)',
    '-' => '− (Subtraction)',
    '*' => '× (Multiplication)',
    '/' => '÷ (Division)',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1 = isset($_POST['num1']) && is_string($_POST['num1']) ? trim($_POST['num1']) : '';
    $num2 = isset($_POST['num2']) && is_string($_POST['num2']) ? trim($_POST['num2']) : '';
    $op = isset($_POST['op']) && is_string($_POST['op']) ? $_POST['op'] : '+';

    if ($num1 === '' || $num2 === '' || !is_numeric($num1) || !is_numeric($num2)) {
        $error = 'Both inputs must be valid numeric values.';
    } elseif (!array_key_exists($op, $operations)) {
        $error = 'Invalid operation selected.';
    } else {
        $a = (float) $num1;
        $b = (float) $num2;
        if ($op === '/' && $b == 0.0) {
            $error = 'Division by zero is not allowed.';
        } else {
            switch ($op) {
                case '+': $res = $a + $b; $symbol = '+'; break;
                case '-': $res = $a - $b; $symbol = '−'; break;
                case '*': $res = $a * $b; $symbol = '×'; break;
                case '/': $res = round($a / $b, 4); $symbol = '÷'; break;
            }
            $equation = "{$num1} {$symbol} {$num2} = {$res}";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator Form | Week 03 Exercise B</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f6f4; color: #20312e; margin: 0; padding: 32px 16px; }
        main { max-width: 560px; margin: 0 auto; background: #fff; border: 1px solid #d7e3df; border-radius: 10px; padding: 26px; }
        h1 { color: #145a50; margin-top: 0; }
        .row { display: grid; grid-template-columns: 1fr 160px 1fr; gap: 10px; margin-bottom: 16px; }
        label { display: block; font-weight: 700; margin-bottom: 6px; font-size: 0.9rem; }
        input, select { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #bdcbc6; border-radius: 6px; font: inherit; }
        button { padding: 10px 20px; border: 0; border-radius: 6px; background: #145a50; color: #fff; font-weight: 700; cursor: pointer; }
        .result { margin-top: 18px; padding: 14px; border-radius: 8px; background: #e8f7ee; border: 1px solid #86c7a0; color: #125335; font-size: 1.2rem; font-weight: 700; }
        .error { margin-top: 18px; padding: 14px; border-radius: 8px; background: #fdecec; border: 1px solid #e6a8a8; color: #9c1c1c; }
        footer { margin-top: 22px; text-align: center; color: #5d6d68; font-size: 0.85rem; }
        @media (max-width: 560px) { .row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <main>
        <h1>PHP Calculator</h1>
        <form method="post" action="calculator.php">
            <div class="row">
                <div>
                    <label for="num1">Number 1</label>
                    <input id="num1" name="num1" type="text" value="<?= e($num1) ?>" placeholder="e.g. 15">
                </div>
                <div>
                    <label for="op">Operation</label>
                    <select id="op" name="op">
                        <?php foreach ($operations as $key => $label): ?>
                            <option value="<?= e($key) ?>" <?= $op === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="num2">Number 2</label>
                    <input id="num2" name="num2" type="text" value="<?= e($num2) ?>" placeholder="e.g. 7">
                </div>
            </div>
            <button type="submit">Calculate</button>
        </form>

        <?php if ($equation !== ''): ?>
            <div class="result"><?= e($equation) ?></div>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <div class="error"><?= e($error) ?></div>
        <?php endif; ?>

        <footer>INS3064 &middot; Week 03 Exercise B &middot; Hoang Hoa Binh (23071307)</footer>
    </main>
</body>
</html>
