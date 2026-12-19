<?php
// INS3064 Homework 3 — Only show completed surveys.
session_name('INS3064Survey');
session_start();
if (!isset($_SESSION['registration'], $_SESSION['survey'])) {
    header('Location: register.php');
    exit;
}

// Start Over clears this application's session and returns to a blank form.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'reset') {
    session_unset();
    session_destroy();
    header('Location: register.php', true, 303);
    exit;
}

function escape(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$profile = $_SESSION['registration'];
$survey = $_SESSION['survey'];
$summary = [
    'Full name' => $profile['name'],
    'Email' => $profile['email'],
    'Age' => $profile['age'],
    'Gender' => $profile['gender'],
    'Favorite language' => $survey['language'],
    'Experience level' => $survey['experience'],
    'Interests' => implode(', ', $survey['interests']),
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Summary | Developer survey</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <header>
        <p>Developer survey &middot; Step 3 of 3</p>
        <h1>Thank you, <?= escape($profile['name']) ?>!</h1>
    </header>
    <form method="post" action="summary.php">
        <dl>
            <?php foreach ($summary as $label => $value): ?>
                <div>
                    <dt><?= $label ?></dt>
                    <dd><?= escape($value) ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
        <button type="submit" name="action" value="reset">Start Over</button>
    </form>
</main>
</body>
</html>
