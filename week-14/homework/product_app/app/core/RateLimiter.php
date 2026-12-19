<?php
final class LoginBlocked extends RuntimeException
{
    public function __construct(public int $seconds)
    {
        $minutes = (int)ceil($seconds / 60);
        parent::__construct("Too many login attempts. Try again in $minutes ".($minutes === 1 ? 'minute.' : 'minutes.'));
    }
}

final class RateLimiter extends Model
{
    private const WINDOW = 900;
    private const LIMIT = 5;

    public function attempt(string $ip, callable $verify): bool
    {
        // Discard expired buckets, then serialize attempts from a single address.
        $this->run('DELETE FROM login_attempts WHERE updated_at<=?', [time() - self::WINDOW]);
        $this->db->beginTransaction();
        try {
            $this->run('INSERT INTO login_attempts(ip,updated_at) VALUES(?,?)
                ON DUPLICATE KEY UPDATE ip=ip', [$ip, time()]);
            $raw = $this->run('SELECT failures FROM login_attempts WHERE ip=? FOR UPDATE', [$ip])->fetchColumn();
            $now = time();
            $times = array_values(array_filter(json_decode($raw, true, 8, JSON_THROW_ON_ERROR),
                static fn(int $t) => $t > $now - self::WINDOW));
            $ok = false;
            if (count($times) < self::LIMIT) {
                $ok = $verify();
                if ($ok) {
                    $this->run('DELETE FROM login_attempts WHERE ip=?', [$ip]);
                } else {
                    $times[] = $now;
                    $this->run('UPDATE login_attempts SET failures=?,updated_at=? WHERE ip=?',
                        [json_encode($times), $now, $ip]);
                }
            }
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
        if (count($times) >= self::LIMIT) throw new LoginBlocked($times[0] + self::WINDOW - $now);
        return $ok;
    }
}
