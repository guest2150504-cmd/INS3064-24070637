<?php
final class UserModel extends Model
{
    public function create(string $username, string $email, string $password): void
    {
        $this->run('INSERT INTO users(username,email,password) VALUES (?,?,?)',
            [$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
    }

    public function find(int $id): array|false
    {
        return $this->run('SELECT * FROM users WHERE id=?', [$id])->fetch();
    }

    public function findByUsername(string $name): array|false
    {
        return $this->run('SELECT * FROM users WHERE username=?', [$name])->fetch();
    }

    public function findByEmail(string $email): array|false
    {
        return $this->run('SELECT * FROM users WHERE email=?', [$email])->fetch();
    }

    public function updateEmail(int $id, string $email): void
    {
        $this->run('UPDATE users SET email=? WHERE id=?', [$email, $id]);
    }

    public function updatePassword(int $id, string $password): void
    {
        $this->run('UPDATE users SET password=?, auth_version=auth_version+1,
            remember_token=NULL, remember_expires=NULL WHERE id=?',
            [password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public function remember(int $id, string $hash, int $expires, int $version): void
    {
        $this->run('UPDATE users SET remember_token=?, remember_expires=? WHERE id=? AND auth_version=?',
            [$hash, $expires, $id, $version]);
    }

    public function rotate(int $id, string $old, string $next): bool
    {
        return $this->run('UPDATE users SET remember_token=? WHERE id=? AND remember_token=? AND remember_expires>?',
            [$next, $id, $old, time()])->rowCount() === 1;
    }

    public function forget(int $id): void
    {
        $this->run('UPDATE users SET remember_token=NULL, remember_expires=NULL WHERE id=?', [$id]);
    }
}
