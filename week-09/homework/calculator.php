<?php
// Nguyen Duc Thinh | 24070637 | Homework 9 | 2026-12-17
session_start();
error_reporting(E_ALL);
ini_set('display_errors', '0');

class DivisionByZeroException extends Exception {}
class InvalidOperatorException extends Exception {}
class InvalidInputException extends Exception {}

function posted(string $key): string
{
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}

function html($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function calculate(string $left, string $op, string $right): string
{
    if (!is_numeric($left) || !is_numeric($right)) {
        throw new InvalidInputException('Enter a number in both fields, for example 12 or 3.5.');
    }
    $a = (float)$left;
    $b = (float)$right;
    if (!is_finite($a) || !is_finite($b)) throw new OverflowException('Use smaller numbers.');
    if (in_array($op, ['/', '%'], true) && $b == 0) {
        throw new DivisionByZeroException('The divisor is zero. Enter a nonzero second number.');
    }
    $result = match ($op) {
        '+' => $a + $b, '-' => $a - $b, '*' => $a * $b,
        '/' => $a / $b, '%' => fmod($a, $b), '**' => $a ** $b,
        default => throw new InvalidOperatorException('Choose an operator from the list.'),
    };
    if (!is_finite($result)) throw new OverflowException('Result exceeds the real-number range. Change the inputs.');
    return $op === '/' ? number_format($result, 4, '.', '') : (string)$result;
}

$ops = ['+', '-', '*', '/', '%', '**'];
$_SESSION['history'] ??= [];
$left = posted('left');
$right = posted('right');
$op = $_SERVER['REQUEST_METHOD'] === 'POST' ? posted('op') : '+';
$message = '';
$kind = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (posted('action') === 'clear') {
        $_SESSION['history'] = [];
        $kind = 'warning';
        $message = 'History cleared.';
    } else {
        $expression = "$left $op $right";
        try {
            $result = calculate($left, $op, $right);
            $message = "$expression = $result";
            array_unshift($_SESSION['history'], ['expression'=>$expression, 'result'=>$result, 'timestamp'=>date('Y-m-d H:i:s')]);
        } catch (Throwable $error) {
            $kind = 'error';
            $known = $error instanceof DivisionByZeroException || $error instanceof InvalidInputException
                || $error instanceof InvalidOperatorException || $error instanceof OverflowException;
            $message = $known ? $error->getMessage() : 'Calculation failed. Check your input and try again.';
            $safeInput = str_replace(["\r","\n"], ' ', $expression);
            $line = sprintf("[%s] %s: %s | Input: \"%s\" | IP: %s\n", date('Y-m-d H:i:s'),
                get_class($error), $message, $safeInput, $_SERVER['REMOTE_ADDR'] ?? 'localhost');
            error_log($line, 3, __DIR__.'/calculator_errors.log');
        }
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Calculator</title><style>
*{box-sizing:border-box}body{margin:32px auto;padding:0 16px;max-width:760px;background:#f2f5f4;color:#19342e;font:16px/1.5 system-ui}
form,table{background:white;padding:16px;border-radius:10px}form{display:flex;gap:12px;flex-wrap:wrap;align-items:end}
input,select,button{font:inherit;padding:8px;border:1px solid #aabbb4;border-radius:5px}input,select{display:block;max-width:100%}input{width:150px}
button{cursor:pointer;background:#185840;color:white}p[role]{padding:12px}.success{background:#d7edde}.error{background:#ffe0df}.warning{background:#fff0b8}
table{width:100%;border-collapse:collapse}td,th{padding:8px;text-align:left;border-bottom:1px solid #ddd}
</style></head><body><h1>Calculator</h1>
<form method="post"><label>First number<input name="left" value="<?= html($left) ?>"></label>
<label>Operator<select name="op"><?php foreach ($ops as $option): ?><option <?= $option === $op ? 'selected' : '' ?>><?= html($option) ?></option><?php endforeach ?></select></label>
<label>Second number<input name="right" value="<?= html($right) ?>"></label><button name="action" value="calculate">Calculate</button>
<button name="action" value="clear">Clear History</button></form>
<?php if ($message !== ''): ?><p role="status" class="<?= html($kind) ?>"><?= html($message) ?></p><?php endif ?>
<h2>History</h2><table><tr><th>Time</th><th>Expression</th><th>Result</th></tr>
<?php foreach ($_SESSION['history'] as $row): ?><tr><td><?= html($row['timestamp']) ?></td><td><?= html($row['expression']) ?></td><td><?= html($row['result']) ?></td></tr><?php endforeach ?>
<?php if (!$_SESSION['history']): ?><tr><td colspan="3">No calculations yet.</td></tr><?php endif ?></table></body></html>