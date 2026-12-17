<div class="bar"><p><?= escape($total) ?> contacts in your directory</p><a class="button" href="?route=/create">Add New Contact</a></div>
<form class="bar" method="get"><input type="hidden" name="route" value="/">
<input type="search" aria-label="Search by name or email" placeholder="Search by name or email" name="q" value="<?= escape($term) ?>">
<button>Search</button><a href="?route=/">Clear</a></form>
<div class="table-wrap"><table><thead><tr>
<?php foreach (['name'=>'Name','email'=>'Email','phone'=>'Phone','group_name'=>'Group','created_at'=>'Created At'] as $key=>$label):
    $next = $sort === $key && $direction === 'asc' ? 'desc' : 'asc';
    $query = http_build_query(['route'=>'/','q'=>$term,'sort'=>$key,'dir'=>$next]); ?>
<th scope="col"><a href="?<?= escape($query) ?>"><?= escape($label) ?> <?= $sort === $key ? ($direction === 'desc' ? '↓' : '↑') : '' ?></a></th>
<?php endforeach ?><th scope="col">Actions</th></tr></thead><tbody>
<?php foreach ($contacts as $row): ?><tr>
<?php foreach (['name','email','phone','group_name','created_at'] as $key): ?><td><?= escape($row[$key]) ?></td><?php endforeach ?>
<td><a href="?route=/contacts/edit&amp;id=<?= escape($row['id']) ?>">Edit</a>
<a class="danger" href="?route=/delete&amp;id=<?= escape($row['id']) ?>">Delete</a></td></tr>
<?php endforeach; if (!$contacts): ?><tr><td colspan="6">No contacts found.</td></tr><?php endif ?>
</tbody></table></div>
