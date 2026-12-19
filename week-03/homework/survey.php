<?php
// INS3064 Homework 3 — Collect programming preferences after registration.
session_name('INS3064Survey');
session_start();
if (!isset($_SESSION['registration'])) {
    header('Location: register.php');
    exit;
}

$languages = ['PHP', 'JavaScript', 'Python', 'Java', 'C++', 'Other'];
$levels = ['Beginner', 'Intermediate', 'Advanced'];
$topics = ['Web Development', 'Mobile Apps', 'Data Science', 'Cybersecurity', 'AI/ML', 'Game Development'];
$language = $_POST['language'] ?? '';
$experience = $_POST['experience'] ?? '';
$interests = $_POST['interests'] ?? [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!in_array($language, $languages, true)) {
        $errors['language'] = 'Select a programming language.';
    }
    if (!in_array($experience, $levels, true)) {
        $errors['experience'] = 'Choose an experience level.';
    }
    // Only keep known topics and reject malformed or empty submissions.
    $selected = is_array($interests) ? $interests : [];
    $interests = array_filter($topics, fn($topic) => in_array($topic, $selected, true));
    if (!$interests || count($interests) !== count($selected)) {
        $errors['interests'] = 'Select at least one interest from the list.';
    }

    if (!$errors) {
        $_SESSION['survey'] = compact('language', 'experience', 'interests');
        header('Location: summary.php', true, 303);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Preferences | Developer survey</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <header>
        <p>Developer survey &middot; Step 2 of 3</p>
        <h1>Your preferences</h1>
    </header>
    <form method="post" action="survey.php" novalidate>
        <div>
            <label for="language">Favorite programming language</label>
            <select name="language" id="language" required>
                <option value="">Select a language</option>
                <?php foreach ($languages as $option): ?>
                    <option value="<?= $option ?>" <?= $language === $option ? 'selected' : '' ?>><?= $option ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['language'])): ?><small role="alert"><?= $errors['language'] ?></small><?php endif; ?>
        </div>
        <fieldset>
            <legend>Experience level</legend>
            <div class="options">
                <?php foreach ($levels as $level): ?>
                    <label><input type="radio" name="experience" value="<?= $level ?>" <?= $experience === $level ? 'checked' : '' ?> required> <?= $level ?></label>
                <?php endforeach; ?>
            </div>
            <?php if (isset($errors['experience'])): ?><small role="alert"><?= $errors['experience'] ?></small><?php endif; ?>
        </fieldset>
        <fieldset>
            <legend>Interests (select one or more)</legend>
            <div class="options topics">
                <?php foreach ($topics as $topic): ?>
                    <label><input type="checkbox" name="interests[]" value="<?= $topic ?>" <?= in_array($topic, $interests, true) ? 'checked' : '' ?>> <?= $topic ?></label>
                <?php endforeach; ?>
            </div>
            <?php if (isset($errors['interests'])): ?><small role="alert"><?= $errors['interests'] ?></small><?php endif; ?>
        </fieldset>
        <button type="submit">View summary &rarr;</button>
    </form>
</main>
</body>
</html>
