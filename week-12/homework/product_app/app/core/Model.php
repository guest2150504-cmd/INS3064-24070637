<?php
abstract class Model {
    protected PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }
    protected function run(string $sql, array $params=[]): PDOStatement {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
    public function delete(int $id): bool {
        return $this->run('DELETE FROM '.static::TABLE.' WHERE id=?',[$id])->rowCount() === 1;
    }
}
