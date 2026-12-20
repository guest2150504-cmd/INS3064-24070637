<h1>My profile</h1>
<form method="post" class="panel form">
    <?php require APP.'/views/token.php'; ?>
    <div><small>USERNAME</small><br><b><?= h($user['username']) ?></b></div>
    <div><small>REGISTERED</small><br><?= h($user['created_at']) ?></div>
    <label>Email<input type="email" required autocomplete="email" name="email" maxlength="100" value="<?= h($user['email']) ?>"></label>
    <div class="actions"><button>Update email</button><a href="?s=change-password">Change password</a></div>
</form>
