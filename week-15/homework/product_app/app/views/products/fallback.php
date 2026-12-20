<section><h1>Products <sup><?= h($total) ?></sup></h1><a class="btn" href="?s=products&a=create">+ Add product</a></section>
<form class="filter" method="post" action="?s=products&amp;a=search">
<?php require APP.'/views/token.php'; ?>
<input class="grow" type="search" aria-label="Product name" placeholder="Search by name" name="q" value="<?= h($q) ?>">
<select name="cat" aria-label="Filter by category"><option value="">All categories</option>
<?php foreach ($categories as $c): ?><option value="<?= h($c['id']) ?>" <?= $cat==$c['id']?'selected':'' ?>><?= h($c['name']) ?></option><?php endforeach ?>
</select><button>Search</button><a href="?s=products">Reset</a></form>
<div class="panel">
<?php foreach ($rows as $row): ?>
<article>
<?php if ($row['image']): ?><img src="uploads/<?= h($row['image']) ?>" alt="<?= h($row['name']) ?>">
<?php else: ?><i aria-hidden="true"><?= h(mb_strtoupper(mb_substr($row['name'],0,1))) ?></i><?php endif ?>
<div class="grow"><a href="?a=detail&amp;id=<?= h($row['id']) ?>"><?= h($row['name']) ?></a>
<p><?= h($row['category']??'Uncategorized') ?></p></div>
<b>$<?= h(number_format($row['price'],2)) ?></b><?php require APP.'/views/actions.php'; ?></article>
<?php endforeach; if (!$rows): ?><p>No matching products. Try another name or category.</p><?php endif ?></div>
<nav class="pages" aria-label="Pagination">
<?php for ($i=0;$i<=$pages+1;$i++):
    $n = $i===0 ? $page-1 : ($i>$pages ? $page+1 : $i);
    $text = $i===0 ? 'Previous' : ($i>$pages ? 'Next' : $i);
    if ($n<1 || $n>$pages): ?><span><?= h($text) ?></span>
    <?php else: ?><a <?= $i===$page?'aria-current="page"':'' ?> href="?<?= h(http_build_query(['q'=>$q,'cat'=>$cat,'page'=>$n])) ?>"><?= h($text) ?></a>
    <?php endif; endfor ?></nav>
