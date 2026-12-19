<?php
/**
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 * Assignment: Week 02 - Exercise C: Prime Numbers (Bonus)
 * Description: Defines a reusable isPrime() function, prints all prime numbers from 1 to 100
 *              in a 5-column grid, and highlights twin primes in red.
 */

function isPrime(int $n): bool
{
    if ($n < 2) {
        return false;
    }
    $limit = (int) sqrt($n);
    for ($i = 2; $i <= $limit; $i++) {
        if ($n % $i === 0) {
            return false;
        }
    }
    return true;
}

$primes = [];
for ($num = 1; $num <= 100; $num++) {
    if (isPrime($num)) {
        $primes[] = $num;
    }
}

// Identify twin primes (pairs differing by 2, e.g., 3 & 5, 11 & 13)
$primeLookup = array_flip($primes);
$twinPrimes = [];
foreach ($primes as $p) {
    if (isset($primeLookup[$p - 2]) || isset($primeLookup[$p + 2])) {
        $twinPrimes[$p] = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Numbers (1–100) | Week 02 Exercise C</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f6; color: #202b2a; margin: 0; padding: 32px 16px; }
        main { max-width: 680px; margin: 0 auto; background: #fff; border: 1px solid #d5dfdc; border-radius: 10px; padding: 26px; }
        h1 { color: #145a50; margin: 0 0 8px; }
        p { color: #52615e; margin: 0 0 18px; }
        .grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; }
        .cell {
            padding: 14px 8px;
            text-align: center;
            font-weight: 700;
            font-size: 1.1rem;
            border: 1px solid #d5e2dd;
            border-radius: 8px;
            background: #f7faf9;
            color: #145a50;
        }
        .twin {
            background: #fdecec;
            border-color: #f0b5b5;
            color: #b42318;
        }
        footer { margin-top: 22px; text-align: center; color: #52615e; font-size: 0.85rem; }
    </style>
</head>
<body>
    <main>
        <h1>Prime Numbers from 1 to 100</h1>
        <p>Total primes found: <strong><?php echo count($primes); ?></strong>. Numbers highlighted in <strong style="color:#b42318;">red</strong> are twin primes.</p>

        <div class="grid">
            <?php foreach ($primes as $prime): ?>
                <div class="cell <?php echo isset($twinPrimes[$prime]) ? 'twin' : ''; ?>">
                    <?php echo $prime; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <footer>INS3064 &middot; Week 02 Exercise C &middot; Hoang Hoa Binh (23071307)</footer>
    </main>
</body>
</html>
