<?php
class ProductModel extends Model {
    const TABLE = 'products';
    const SELECT = 'SELECT p.*,c.name AS category FROM products p LEFT JOIN categories c ON c.id=p.category_id';
    function find(int $id) {
        return $this->run(self::SELECT.' WHERE p.id=?',[$id])->fetch();
    }
    function browse(string $q,int $cat,int $page): array {
        $where = " WHERE p.name LIKE ? ESCAPE '!'";
        $params = ['%'.strtr($q,['!'=>'!!','%'=>'!%','_'=>'!_']).'%'];
        if ($cat) {
            $where .= ' AND p.category_id=?';
            $params[] = $cat;
        }
        $total = (int)$this->run('SELECT COUNT(*) FROM products p'.$where,$params)->fetchColumn();
        $pages = max(1,(int)ceil($total/10));
        $page = min($pages,max(1,$page));
        $rows = $this->run(self::SELECT.$where.' ORDER BY p.id DESC LIMIT 10 OFFSET ?',
            [...$params,($page-1)*10])->fetchAll();
        return compact('total','pages','page','rows');
    }
    function save(int $id,array $data): void {
        if ($id) $this->run('UPDATE products SET name=?,description=?,price=?,category_id=?,image=? WHERE id=?',[...$data,$id]);
        else $this->run('INSERT INTO products(name,description,price,category_id,image) VALUES(?,?,?,?,?)',$data);
    }
}
