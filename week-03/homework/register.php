<?php
// INS3064 Homework 3 — Nguyen Duc Thinh, 24070637
session_name('INS3064Survey');
session_start();

function field(string $key): string
{
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}

function escape(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$genders = ['Male', 'Female', 'Other'];
$name = trim(field('name'));
$email = trim(field('email'));
$age = trim(field('age'));
$gender = field('gender');
$errors = [];

// Validate every field before creating the registration session.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = field('password');
    $confirmation = field('confirm_password');
    if ($name === '') {
        $errors['name'] = 'Enter your full name.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address, such as alex@example.com.';
    }
    if (mb_strlen($password, 'UTF-8') < 6) {
        $errors['password'] = 'Use at least 6 characters.';
    }
    if ($confirmation === '' || $confirmation !== $password) {
        $errors['confirm_password'] = 'Re-enter the same password.';
    }
    if (filter_var($age, FILTER_VALIDATE_INT, ['options' => ['min_range' => 10, 'max_range' => 100]]) === false) {
        $errors['age'] = 'Enter a whole number from 10 to 100.';
    }
    if (!in_array($gender, $genders, true)) {
        $errors['gender'] = 'Choose one gender option.';
    }

    if (!$errors) {
        // Only non-sensitive profile fields are needed for the summary.
        session_regenerate_id(true);
        $_SESSION['registration'] = compact('name', 'email', 'age', 'gender');
        unset($_SESSION['survey']);
        header('Location: survey.php', true, 303);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration | Developer survey</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <header>
        <p>Developer survey &middot; Step 1 of 3</p>
        <h1>Registration</h1>
    </header>
    <form method="post" action="register.php" novalidate>
        <div>
            <label for="name">Full name</label>
            <input type="text" name="name" id="name" autocomplete="name" value="<?= escape($name) ?>" required>
            <?php if (isset($errors['name'])): ?><small role="alert"><?= $errors['name'] ?></small><?php endif; ?>
        </div>
        <div>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" autocomplete="email" value="<?= escape($email) ?>" required>
            <?php if (isset($errors['email'])): ?><small role="alert"><?= $errors['email'] ?></small><?php endif; ?>
        </div>
        <div class="pair">
            <div>
                <label for="password">Password</label>
                <input type="password" name="password" id="password" autocomplete="new-password" minlength="6" placeholder="At least 6 characters" required>
                <?php if (isset($errors['password'])): ?><small role="alert"><?= $errors['password'] ?></small><?php endif; ?>
            </div>
            <div>
                <label for="confirm_password">Confirm password</label>
                <input type="password" name="confirm_password" id="confirm_password" autocomplete="new-password" required>
                <?php if (isset($errors['confirm_password'])): ?><small role="alert"><?= $errors['confirm_password'] ?></small><?php endif; ?>
            </div>
        </div>
        <div>
            <label for="age">Age</label>
            <input type="number" id="age" name="age" min="10" max="100" value="<?= escape($age) ?>" required>
            <?php if (isset($errors['age'])): ?><small role="alert"><?= $errors['age'] ?></small><?php endif; ?>
        </div>
        <fieldset>
            <legend>Gender</legend>
            <div class="options">
                <?php foreach ($genders as $option): ?>
                    <label><input type="radio" name="gender" value="<?= $option ?>" <?= $gender === $option ? 'checked' : '' ?> required> <?= $option ?></label>
                <?php endforeach; ?>
            </div>
            <?php if (isset($errors['gender'])): ?><small role="alert"><?= $errors['gender'] ?></small><?php endif; ?>
        </fieldset>
        <button type="submit">Continue to survey &rarr;</button>
    </form>
</main>
</body>
</html>
