<?php
/**
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 * Assignment: Week 02 - Exercise A: BMI Calculator
 * Description: Computes Body Mass Index (BMI) and classifies it into four categories,
 *              plus a bonus table testing multiple height/weight combinations.
 */

// Primary sample variables
$height = 1.72; // meters
$weight = 65.0; // kilograms

function calculateBmi(float $weightKg, float $heightM): float
{
    if ($heightM <= 0) {
        return 0.0;
    }
    return round($weightKg / ($heightM * $heightM), 2);
}

function classifyBmi(float $bmi): string
{
    if ($bmi < 18.5) {
        return 'Underweight';
    } elseif ($bmi < 25.0) {
        return 'Normal weight';
    } elseif ($bmi < 30.0) {
        return 'Overweight';
    } else {
        return 'Obese';
    }
}

$bmi = calculateBmi($weight, $height);
$category = classifyBmi($bmi);

// Bonus: multiple test cases covering all four BMI categories
$testCases = [
    ['label' => 'Case 1 (Underweight)', 'height' => 1.75, 'weight' => 52.0],
    ['label' => 'Case 2 (Normal)',      'height' => 1.72, 'weight' => 65.0],
    ['label' => 'Case 3 (Overweight)',  'height' => 1.70, 'weight' => 78.0],
    ['label' => 'Case 4 (Obese)',       'height' => 1.65, 'weight' => 88.0],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator | Week 02 Exercise A</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f6; color: #202b2a; margin: 0; padding: 32px 16px; }
        main { max-width: 760px; margin: 0 auto; background: #fff; border: 1px solid #d5dfdc; border-radius: 10px; padding: 26px; }
        h1, h2 { color: #145a50; margin-top: 0; }
        h2 { margin-top: 26px; font-size: 1.15rem; }
        .summary { background: #eef7f3; border-left: 4px solid #145a50; padding: 14px 18px; border-radius: 4px; line-height: 1.75; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #d9e3e0; padding: 10px 12px; text-align: left; }
        th { background: #145a50; color: #fff; }
        tbody tr:nth-child(even) { background: #f7faf9; }
        footer { margin-top: 22px; text-align: center; color: #52615e; font-size: 0.85rem; }
    </style>
</head>
<body>
    <main>
        <h1>BMI Calculator</h1>
        <div class="summary">
            <div><strong>Height:</strong> <?php echo number_format($height, 2); ?> m</div>
            <div><strong>Weight:</strong> <?php echo number_format($weight, 1); ?> kg</div>
            <div><strong>Calculated BMI:</strong> <?php echo number_format($bmi, 2); ?></div>
            <div><strong>Category:</strong> <?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?></div>
        </div>

        <h2>Test Cases (Bonus)</h2>
        <table>
            <thead>
                <tr>
                    <th>Test Case</th>
                    <th>Height (m)</th>
                    <th>Weight (kg)</th>
                    <th>BMI</th>
                    <th>Category</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($testCases as $case):
                    $caseBmi = calculateBmi($case['weight'], $case['height']);
                    $caseCat = classifyBmi($caseBmi);
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($case['label'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo number_format($case['height'], 2); ?></td>
                        <td><?php echo number_format($case['weight'], 1); ?></td>
                        <td><?php echo number_format($caseBmi, 2); ?></td>
                        <td><?php echo htmlspecialchars($caseCat, ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <footer>INS3064 &middot; Week 02 Exercise A &middot; Hoang Hoa Binh (23071307)</footer>
    </main>
</body>
</html>
