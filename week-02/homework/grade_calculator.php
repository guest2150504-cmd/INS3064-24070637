<?php
// INS3064 Homework 2 — Nguyen Duc Thinh, 24070637
// The sample includes perfect, zero, identical and boundary scores.
$students = [
    ['name' => 'Mai Anh Tran', 'scores' => [85, 92, 78, 90]],
    ['name' => 'Minh Le', 'scores' => [60, 60, 60, 60]],
    ['name' => 'Linh Pham', 'scores' => [100, 100, 100, 100]],
    ['name' => 'An Nguyen', 'scores' => [0, 0, 0, 0]],
    ['name' => 'Duy Hoang', 'scores' => [95, 85, 92, 88]],
    ['name' => 'Thu Do', 'scores' => [80, 70, 90, 80]],
    ['name' => 'Bao Vu', 'scores' => [0, 90, 95, 95]],
];

function calculateAverage(array $scores): float
{
    $total = 0;
    $count = count($scores);
    for ($i = 0; $i < $count; $i++) {
        $total += $scores[$i];
    }
    return round($total / $count, 1);
}

function assignGrade(float $average): string
{
    if ($average >= 90) {
        return 'A';
    } elseif ($average >= 80) {
        return 'B';
    } elseif ($average >= 70) {
        return 'C';
    } elseif ($average >= 60) {
        return 'D';
    } else {
        return 'F';
    }
}

// Calculate once, then rank the complete records by their averages.
$results = [];
foreach ($students as $student) {
    $scores = $student['scores'];
    $average = calculateAverage($scores);
    $results[] = [
        'name' => $student['name'],
        'scores' => $scores,
        'average' => $average,
        'highest' => max($scores),
        'lowest' => min($scores),
        'grade' => assignGrade($average),
    ];
}
usort($results, fn($a, $b) => $b['average'] <=> $a['average']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Grade Calculator</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; color: #162d35; background: #f6f4ee; font: 16px/1.5 "Segoe UI", sans-serif; }
        main { margin: 8vh auto; width: min(1050px, 94%); }
        header { padding: 32px 4%; color: white; background: #153c40; border-radius: 20px 20px 0 0; }
        h1 { margin: 0 0 10px; font: normal clamp(2rem, 4vw, 3.1rem) Georgia, serif; }
        p { margin: 0; color: #d7ebe5; }
        .sheet { overflow-x: auto; border: 1px solid #dce1df; background: white; border-radius: 0 0 20px 20px; }
        table { width: 100%; border-collapse: collapse; font-variant-numeric: tabular-nums; }
        th, td { white-space: nowrap; text-align: center; padding: 15px 18px; }
        thead { color: #315850; background: #e2ede7; }
        tbody tr:nth-child(even) { background: #f7f9f8; }
        tbody tr:hover { background: #fff4e7; }
        th:nth-child(2), .scores { text-align: left; }
        .scores { word-spacing: 4px; }
        .grade { display: inline-block; padding: 4px 0; width: 36px; border-radius: 9px; font-weight: bold; }
        .grade-A { color: #126344; background: #d4f3e4; }
        .grade-B { color: #164f92; background: #e0eeff; }
        .grade-C { color: #643d8c; background: #ede5fb; }
        .grade-D { color: #864610; background: #ffebcc; }
        .grade-F { color: #a12932; background: #ffe0e2; }
        footer { color: #516269; margin: 18px 4%; font-size: .94rem; }
    </style>
</head>
<body>
<main>
    <header>
        <h1>Student Grade Calculator</h1>
        <p><?= count($results) ?> students &middot; Ranked by average, highest first</p>
    </header>
    <div class="sheet" role="region" aria-label="Student scores and grades" tabindex="0">
        <table>
            <thead>
                <tr>
                    <?php foreach (['Rank', 'Name', 'Scores', 'Average', 'Highest', 'Lowest', 'Grade'] as $column): ?>
                        <th scope="col"><?= $column ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $index => $result): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <th scope="row"><?= htmlspecialchars($result['name'], ENT_QUOTES, 'UTF-8') ?></th>
                        <td class="scores"><?= implode(', ', $result['scores']) ?></td>
                        <td><strong><?= number_format($result['average'], 1) ?></strong></td>
                        <td><?= $result['highest'] ?></td>
                        <td><?= $result['lowest'] ?></td>
                        <td><span class="grade grade-<?= $result['grade'] ?>"><?= $result['grade'] ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <footer>Grade thresholds &nbsp; A ≥ 90 &nbsp; B ≥ 80 &nbsp; C ≥ 70 &nbsp; D ≥ 60 &nbsp; F &lt; 60</footer>
</main>
</body>
</html>
