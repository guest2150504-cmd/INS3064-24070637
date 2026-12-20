<?php
class CategoryModel extends Model {
    public function delete(int $id): bool {
        return $this->run('DELETE FROM categories WHERE id=?', [$id])->rowCount() === 1;
    }
    function all(): array {
        return $this->run('SELECT c.*, (SELECT COUNT(*) FROM products WHERE category_id=c.id) AS total
            FROM categories c ORDER BY name,id')->fetchAll();
    }
    function find(int $id) {
        return $this->run('SELECT * FROM categories WHERE id=?',[$id])->fetch();
    }
    function save(int $id,array $data): void {
        if ($id) $this->run('UPDATE categories SET name=?,description=? WHERE id=?',[...$data,$id]);
        else $this->run('INSERT INTO categories(name,description) VALUES(?,?)',$data);
    }
}
