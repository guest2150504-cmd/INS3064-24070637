<?php
final class ProductModel extends Model
{
    public function find(int $id): array|false
    {
        return $this->run('SELECT p.*, c.name AS category FROM products p
            LEFT JOIN categories c ON c.id=p.category_id WHERE p.id=?', [$id])->fetch();
    }

    public function matching(string $search, int $category): array
    {
        $pattern = '%'.strtr($search, ['!'=>'!!', '%'=>'!%', '_'=>'!_']).'%';
        return $this->run("SELECT p.*, c.name AS category FROM products p
            LEFT JOIN categories c ON c.id=p.category_id
            WHERE p.name LIKE ? ESCAPE '!' AND (?=0 OR p.category_id=?)
            ORDER BY p.id DESC", [$pattern, $category, $category])->fetchAll();
    }

    public function browse(string $q, int $cat, int $page): array
    {
        $pattern = '%'.strtr($q, ['!'=>'!!', '%'=>'!%', '_'=>'!_']).'%';
        $params = [$pattern, $cat, $cat];
        $total = (int)$this->run("SELECT COUNT(*) FROM products
            WHERE name LIKE ? ESCAPE '!' AND (?=0 OR category_id=?)", $params)->fetchColumn();
        $pages = max(1, (int)ceil($total / 10));
        $page = min($pages, max(1, $page));
        $rows = $this->run("SELECT p.*, c.name AS category FROM products p
            LEFT JOIN categories c ON c.id=p.category_id
            WHERE p.name LIKE ? ESCAPE '!' AND (?=0 OR p.category_id=?)
            ORDER BY p.id DESC LIMIT 10 OFFSET ?", [...$params, ($page-1)*10])->fetchAll();
        return compact('total', 'pages', 'page', 'rows');
    }

    public function save(int $id, array $data): void
    {
        if ($id) $this->run('UPDATE products SET name=?,description=?,price=?,category_id=?,image=? WHERE id=?', [...$data,$id]);
        else $this->run('INSERT INTO products(name,description,price,category_id,image) VALUES(?,?,?,?,?)', $data);
    }

    public function delete(int $id): bool
    {
        return $this->run('DELETE FROM products WHERE id=?', [$id])->rowCount() === 1;
    }
}
