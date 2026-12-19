<?php
// INS3064 Homework 1 — Personal portfolio
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Keep the profile and all section content together for easy updates.
$fullName = 'Nguyễn Đức Thịnh';
$initials = 'NT';
$studentId = '24070637';
$university = 'International School, Vietnam National University, Hanoi';
$bio = "I study Management Information Systems (MIS) at the $university. I enjoy turning everyday tasks into small web applications, from a contact manager to a calculator that explains input errors.";
$education = [
    ['stage' => 'Management Information Systems (MIS)', 'details' => $university . ' (VNU-IS)'],
    ['stage' => 'Secondary education', 'details' => 'Trung Văn High School'],
];
$skills = [
    'HTML & CSS' => 'Intermediate',
    'PHP' => 'Intermediate',
    'MySQL' => 'Intermediate',
    'JavaScript' => 'Beginner',
];
$interests = ['Singing', 'Drawing', 'Watching movies and TV series'];

// Format the page title and the server time for this request.
$pageTitle = $fullName . ' | Student portfolio';
$lastUpdated = date('d M Y, H:i');

function escape(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($pageTitle) ?></title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f6f4ee; color: #172d35; font: 17px/1.55 "Segoe UI", sans-serif; }
        .page { width: min(1040px, 92%); margin: 5vh auto; }
        header { display: flex; align-items: center; gap: 6%; padding: 5%; border-radius: 24px; background: #153c40; color: white; }
        .identity { flex: 1; }
        .label { color: #ffcb96; font-size: .82rem; font-weight: bold; letter-spacing: .12em; text-transform: uppercase; }
        h1, h2 { font-family: Georgia, serif; font-weight: normal; line-height: 1.15; }
        h1 { font-size: clamp(2.3rem, 5.2vw, 4.4rem); margin: 18px 0; }
        header p { max-width: 60ch; margin: 0; color: #e0ede9; }
        .portrait { display: grid; place-items: center; width: 23%; aspect-ratio: 1; border-radius: 50% 50% 10% 10%;
            background: #ffcb96; color: #153c40; font: italic clamp(3rem, 8vw, 6rem) Georgia, serif; }
        main { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin: 18px 0; }
        section { background: white; border: 1px solid #dfdfd6; border-radius: 20px; padding: 26px 32px; }
        h2 { font-size: 1.8rem; color: #12635a; margin: 0 0 16px; }
        ul { margin: 0; padding: 0; list-style: none; }
        li { padding: 8px 0; }
        li + li { border-top: 1px solid #ebede8; }
        .skill { display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; }
        .level { font-size: .9rem; color: #166257; }
        .interests { grid-column: 1 / -1; }
        .interests ul { display: flex; gap: 10px; flex-wrap: wrap; }
        .interests li { background: #f5eee3; border: 0; padding: 6px 16px; border-radius: 20px; }
        footer { font-size: .9rem; color: #526367; text-align: right; }
        @media (max-width: 670px) {
            header { flex-direction: column-reverse; align-items: start; gap: 22px; padding: 28px; }
            .portrait { width: 108px; }
            main { grid-template-columns: 1fr; }
            section { padding: 22px; }
        }
    </style>
</head>
<body>
<div class="page">
    <header>
        <div class="identity">
            <div class="label">Student portfolio &nbsp; / &nbsp; ID <?= escape($studentId) ?></div>
            <h1><?= escape($fullName) ?></h1>
            <p><?= escape($bio) ?></p>
        </div>
        <div class="portrait" role="img" aria-label="Profile photo placeholder for <?= escape($fullName) ?>">
            <?= escape($initials) ?>
        </div>
    </header>
    <main>
        <!-- Render the education history and self-assessed skills from the profile. -->
        <section>
            <h2>Education</h2>
            <ul>
                <?php foreach ($education as $entry): ?>
                    <li><strong><?= escape($entry['stage']) ?></strong><br><?= escape($entry['details']) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
        <section>
            <h2>Technical skills</h2>
            <ul>
                <?php foreach ($skills as $skill => $level): ?>
                    <li class="skill">
                        <span><?= escape($skill) ?></span>
                        <span class="level"><?= escape($level) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <section class="interests">
            <h2>Interests</h2>
            <ul>
                <?php foreach ($interests as $interest): ?>
                    <li><?= escape($interest) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>
    <footer>Last updated: <?= escape($lastUpdated) ?> (Vietnam time)</footer>
</div>
</body>
</html>
