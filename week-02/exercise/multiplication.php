<?php
/**
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 * Assignment: Week 02 - Exercise B: Multiplication Table
 * Description: Generates a 2-to-9 multiplication table using nested for loops,
 *              highlighting multiples of 10 and perfect squares.
 */

$max = 9;

function isPerfectSquare(int $number): bool
{
    $root = (int) sqrt($number);
    return $root * $root === $number;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplication Table (2 to 9) | Week 02 Exercise B</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f6; color: #202b2a; margin: 0; padding: 32px 16px; }
        main { max-width: 1050px; margin: 0 auto; background: #fff; border: 1px solid #d5dfdc; border-radius: 10px; padding: 24px; }
        h1 { color: #145a50; margin: 0 0 8px; }
        .legend { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 16px; font-size: 0.9rem; }
        .swatch { display: inline-block; padding: 3px 10px; border-radius: 4px; border: 1px solid #cdd8d5; }
        .mult10 { background: #fff3cd; font-weight: 700; color: #7a5400; }
        .square { background: #d9f2e6; font-weight: 700; color: #0f5132; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: center; }
        th, td { border: 1px solid #d6e0dd; padding: 9px 8px; white-space: nowrap; }
        th { background: #145a50; color: #fff; }
        tbody tr:nth-child(even) td:not(.mult10):not(.square) { background: #f7faf9; }
        footer { margin-top: 20px; text-align: center; color: #52615e; font-size: 0.85rem; }
    </style>
</head>
<body>
    <main>
        <h1>Multiplication Table (2 to <?php echo $max; ?>)</h1>
        <div class="legend">
            <span class="swatch mult10">Yellow: Multiple of 10</span>
            <span class="swatch square">Green: Perfect Square</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>&times;</th>
                        <?php for ($col = 2; $col <= $max; $col++): ?>
                            <th><?php echo $col; ?></th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($row = 1; $row <= 10; $row++): ?>
                        <tr>
                            <th><?php echo $row; ?></th>
                            <?php for ($col = 2; $col <= $max; $col++):
                                $result = $row * $col;
                                $class = '';
                                if ($result % 10 === 0) {
                                    $class = 'mult10';
                                } elseif (isPerfectSquare($result)) {
                                    $class = 'square';
                                }
                            ?>
                                <td class="<?php echo $class; ?>">
                                    <?php echo $col . ' &times; ' . $row . ' = ' . $result; ?>
                                </td>
                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>

        <footer>INS3064 &middot; Week 02 Exercise B &middot; Hoang Hoa Binh (23071307)</footer>
    </main>
</body>
</html>
