<h1>Log in</h1>
<p>Manage products and categories in your catalog.</p>
<form method="post" action="login" class="form">
    <?php require APP.'/views/token.php'; ?>
    <label>Username or email<input name="identity" autocomplete="username" maxlength="100" required value="<?= h($old['identity'] ?? '') ?>"></label>
    <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
    <label class="check"><input type="checkbox" name="remember_me" value="1"> Remember me for 30 days</label>
    <button>Log in</button>
</form>
<p>New to Form Studio? <a href="register">Create an account</a></p>
