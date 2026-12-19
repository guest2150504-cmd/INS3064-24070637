<h1>Create account</h1>
<form method="post" action="register" class="form">
    <?php require APP.'/views/token.php'; ?>
    <label>Username<input name="username" autocomplete="username" required maxlength="50" value="<?= h($old['username'] ?? '') ?>"></label>
    <label>Email<input type="email" name="email" autocomplete="email" required maxlength="100" value="<?= h($old['email'] ?? '') ?>"></label>
    <?php require APP.'/views/passwords.php'; ?>
    <button>Create account</button>
</form>
<p>Already registered? <a href="login">Log in</a></p>
