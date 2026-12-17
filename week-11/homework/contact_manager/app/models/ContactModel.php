<?php
namespace App\Models;

final class ContactModel extends Model
{
    public const COLUMNS = ['name','email','phone','group_name','created_at'];

    public function search(string $term, string $sort, string $direction): array
    {
        $column = in_array($sort, self::COLUMNS, true) ? $sort : 'name';
        $order = $direction === 'desc' ? 'DESC' : 'ASC';
        $pattern = '%' . strtr($term, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $statement = $this->db->prepare("SELECT * FROM contacts
            WHERE name LIKE ? ESCAPE '!' OR email LIKE ? ESCAPE '!'
            ORDER BY $column $order, id ASC");
        $statement->execute([$pattern, $pattern]);
        return $statement->fetchAll();
    }

    public function countAll(): int
    {
        $statement = $this->db->prepare('SELECT COUNT(*) FROM contacts');
        $statement->execute();
        return (int)$statement->fetchColumn();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM contacts WHERE id = ?');
        $statement->execute([$id]);
        return $statement->fetch() ?: null;
    }

    public function emailTaken(string $email, int $exceptId): bool
    {
        $statement = $this->db->prepare('SELECT id FROM contacts WHERE email = ? AND id <> ?');
        $statement->execute([$email, $exceptId]);
        return (bool)$statement->fetchColumn();
    }

    public function insert(array $contact): void
    {
        $statement = $this->db->prepare('INSERT INTO contacts (name,email,phone,group_name,notes)
            VALUES (:name,:email,:phone,:group_name,:notes)');
        $statement->execute($contact);
    }

    public function update(int $id, array $contact): void
    {
        $statement = $this->db->prepare('UPDATE contacts SET name=:name, email=:email,
            phone=:phone, group_name=:group_name, notes=:notes WHERE id=:id');
        $statement->execute($contact + ['id' => $id]);
    }

    public function delete(int $id): void
    {
        $statement = $this->db->prepare('DELETE FROM contacts WHERE id=?');
        $statement->execute([$id]);
    }
}
