<form class="card" method="post" action="?route=/delete&amp;id=<?= escape($contact['id']) ?>">
<p>Are you sure you want to delete this contact?</p><strong><?= escape($contact['name']) ?></strong>
<span><?= escape($contact['email']) ?> · <?= escape($contact['group_name']) ?></span>
<input type="hidden" name="token" value="<?= escape($_SESSION['token']) ?>">
<div><button class="remove">Confirm deletion</button> <a href="?route=/">Cancel</a></div></form>
