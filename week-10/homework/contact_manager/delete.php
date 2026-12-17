<?php
// GET previews the selected row. POST confirms deletion.
require __DIR__.'/config.php';
$contact = requestedContact();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verifyForm();
    queryContacts('DELETE FROM contacts WHERE id=?',[$contact['id']]);
    backToList('Contact deleted successfully.');
}
pageHeader('Delete contact');
?>
<form class="card" method="post" action="delete.php?id=<?= h($contact['id']) ?>">
<p>Are you sure you want to delete this contact?</p><strong><?= h($contact['name']) ?></strong>
<span><?= h($contact['email']) ?> · <?= h($contact['group_name']) ?></span>
<input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
<div><button class="remove">Confirm deletion</button> <a href="index.php">Cancel</a></div></form>

<?php require __DIR__.'/footer.php'; ?>