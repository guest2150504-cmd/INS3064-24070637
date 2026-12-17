<?php
// Display the searchable, sortable directory.
require __DIR__.'/config.php';
$columns = ['name','email','phone','group_name','created_at'];
$sort = field($_GET,'sort');
if (!in_array($sort,$columns,true)) $sort='name';
$direction = field($_GET,'dir')==='desc' ? 'desc' : 'asc';
$term = field($_GET,'q');
$pattern = '%'.strtr($term,['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
$contacts = queryContacts("SELECT * FROM contacts WHERE name LIKE ? ESCAPE '!' OR email LIKE ? ESCAPE '!'
    ORDER BY $sort $direction, id",[$pattern,$pattern])->fetchAll();
$total = queryContacts('SELECT COUNT(*) FROM contacts')->fetchColumn();
pageHeader('Contacts');
?>
<div class="bar"><p><?= h($total) ?> contacts in your directory</p><a class="button" href="add.php">Add New Contact</a></div>
<form class="bar" method="get">
<input type="search" aria-label="Search by name or email" placeholder="Search by name or email" name="q" value="<?= h($term) ?>">
<button>Search</button><a href="index.php">Clear</a></form>
<div class="table-wrap"><table><thead><tr>
<?php foreach (['name'=>'Name','email'=>'Email','phone'=>'Phone','group_name'=>'Group','created_at'=>'Created At'] as $key=>$label):
    $next = $sort === $key && $direction === 'asc' ? 'desc' : 'asc';
    $query = http_build_query(['q'=>$term,'sort'=>$key,'dir'=>$next]); ?>
<th scope="col"><a href="?<?= h($query) ?>"><?= h($label) ?> <?= $sort === $key ? ($direction === 'desc' ? '↓' : '↑') : '' ?></a></th>
<?php endforeach ?><th scope="col">Actions</th></tr></thead><tbody>
<?php foreach ($contacts as $row): ?><tr>
<?php foreach (['name','email','phone','group_name','created_at'] as $key): ?><td><?= h($row[$key]) ?></td><?php endforeach ?>
<td><a href="edit.php?id=<?= h($row['id']) ?>">Edit</a>
<a class="danger" href="delete.php?id=<?= h($row['id']) ?>">Delete</a></td></tr>
<?php endforeach; if (!$contacts): ?><tr><td colspan="6">No contacts found.</td></tr><?php endif ?>
</tbody></table></div>

<?php require __DIR__.'/footer.php'; ?>