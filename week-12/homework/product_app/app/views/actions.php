<div class="actions"><a href="<?= h($home) ?>&amp;a=edit&amp;id=<?= h($row['id']) ?>">Edit</a>
<form method="post" action="<?= h($home) ?>&amp;a=delete&amp;id=<?= h($row['id']) ?>" onsubmit="return confirm('Delete this <?= $section==='products'?'product?':'category? Its products will become uncategorized.' ?>')">
<input type="hidden" name="token" value="<?= h($token) ?>"><button class="delete">Delete</button></form></div>
