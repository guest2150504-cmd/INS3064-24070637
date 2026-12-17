<?php
// Keep submitted values and per-field feedback on validation failures.
$id = (int)($contact['id'] ?? 0);
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyForm();
    $values = [];
    foreach (['name','email','phone','group_name','notes'] as $key) $values[$key] = field($_POST,$key);
    $contact = $values + $contact;
    if ($values['name']==='' || mb_strlen($values['name'])>100) $errors['name']='Enter a name of 1 to 100 characters.';
    if (!filter_var($values['email'],FILTER_VALIDATE_EMAIL) || strlen($values['email'])>150) $errors['email']='Enter a valid email address.';
    elseif (queryContacts('SELECT id FROM contacts WHERE email=? AND id<>?',[$values['email'],$id])->fetch())
        $errors['email']='This email is already in use.';
    if (mb_strlen($values['phone'])>20) $errors['phone']='Use up to 20 characters.';
    if (!in_array($values['group_name'],GROUPS,true)) $errors['group_name']='Choose a group from the list.';
    if (strlen($values['notes'])>65535) $errors['notes']='Shorten the notes.';
    if (!$errors) {
        try {
            if ($id) queryContacts('UPDATE contacts SET name=:name,email=:email,phone=:phone,group_name=:group_name,notes=:notes WHERE id=:id',$values+['id'=>$id]);
            else queryContacts('INSERT INTO contacts(name,email,phone,group_name,notes) VALUES(:name,:email,:phone,:group_name,:notes)',$values);
            backToList($id ? 'Contact updated successfully.' : 'Contact added successfully.');
        } catch (PDOException $e) {
            if ((int)($e->errorInfo[1] ?? 0)!==1062) throw $e;
            $errors['email']='This email is already in use.';
        }
    }
    http_response_code(422);
}
pageHeader($id ? 'Edit contact' : 'Add new contact');
$action = $id ? 'edit.php?id='.$id : 'add.php';
?>
<form class="card" method="post" action="<?= h($action) ?>">
<input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
<?php foreach (['name'=>'Name','email'=>'Email','phone'=>'Phone','group_name'=>'Group','notes'=>'Notes'] as $key=>$label): ?>
<label><?= h($label) ?>
<?php if ($key === 'group_name'): ?><select name="group_name">
<?php foreach (GROUPS as $group): ?>
<option <?= $group === ($contact[$key] ?? '') ? 'selected' : '' ?>><?= h($group) ?></option>
<?php endforeach ?></select>
<?php elseif ($key === 'notes'): ?><textarea name="notes" rows="4"><?= h($contact[$key] ?? '') ?></textarea>
<?php else: ?><input name="<?= h($key) ?>" type="<?= ['name'=>'text','email'=>'email','phone'=>'tel'][$key] ?>"
maxlength="<?= ['name'=>100,'email'=>150,'phone'=>20][$key] ?>" <?= $key !== 'phone' ? 'required' : '' ?> value="<?= h($contact[$key] ?? '') ?>">
<?php endif; if (isset($errors[$key])): ?><span class="error" role="alert"><?= h($errors[$key]) ?></span><?php endif ?>
</label><?php endforeach ?><div><button>Save contact</button> <a href="index.php">Cancel</a></div></form>

<?php require __DIR__.'/footer.php'; ?>