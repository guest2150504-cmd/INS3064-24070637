<div class="actions">
    <a href="<?= h($home) ?>&amp;a=edit&amp;id=<?= h($row['id']) ?>">Edit</a>
    <form method="post" class="remove" action="<?= h($home) ?>&amp;a=delete&amp;id=<?= h($row['id']) ?>">
        <?php require APP.'/views/token.php'; ?>
        <button class="delete">Delete</button>
    </form>
</div>
