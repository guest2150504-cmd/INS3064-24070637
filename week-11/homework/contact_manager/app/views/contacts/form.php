<form class="card" method="post" action="<?= escape($action) ?>">
<input type="hidden" name="token" value="<?= escape($_SESSION['token']) ?>">
<?php foreach (['name'=>'Name','email'=>'Email','phone'=>'Phone','group_name'=>'Group','notes'=>'Notes'] as $key=>$label): ?>
<label><?= escape($label) ?>
<?php if ($key === 'group_name'): ?><select name="group_name">
<?php foreach (\App\Controllers\ContactController::GROUPS as $group): ?>
<option <?= $group === ($contact[$key] ?? '') ? 'selected' : '' ?>><?= escape($group) ?></option>
<?php endforeach ?></select>
<?php elseif ($key === 'notes'): ?><textarea name="notes" rows="4"><?= escape($contact[$key] ?? '') ?></textarea>
<?php else: ?><input name="<?= escape($key) ?>" type="<?= ['name'=>'text','email'=>'email','phone'=>'tel'][$key] ?>"
maxlength="<?= ['name'=>100,'email'=>150,'phone'=>20][$key] ?>" <?= $key !== 'phone' ? 'required' : '' ?> value="<?= escape($contact[$key] ?? '') ?>">
<?php endif; if (isset($errors[$key])): ?><span class="error" role="alert"><?= escape($errors[$key]) ?></span><?php endif ?>
</label><?php endforeach ?><div><button>Save contact</button> <a href="?route=/">Cancel</a></div></form>
