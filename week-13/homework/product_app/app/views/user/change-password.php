<h1>Change password</h1>
<form method="post" class="panel form">
    <?php require APP.'/views/token.php'; ?>
    <label>Current password<input name="current_password" type="password" required autocomplete="current-password"></label>
    <?php require APP.'/views/passwords.php'; ?>
    <div class="actions"><button>Change password</button><a href="?s=profile">Cancel</a></div>
</form>
