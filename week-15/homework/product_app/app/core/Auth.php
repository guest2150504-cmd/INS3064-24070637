<?php
final class Auth
{
    private const COOKIE = 'remember_me_15';
    private const IDLE = 1800;
    private ?array $current = null;

    public function __construct(private UserModel $users, private RateLimiter $limiter) {}

    public static function start(): void
    {
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.gc_maxlifetime', (string)self::IDLE);
        session_name('FORMSTUDIO15');
        session_set_cookie_params(Security::cookie());
        session_start();
        if (in_array($_SERVER['REQUEST_METHOD'], ['POST','DELETE','PUT','PATCH'], true)) Csrf::validate();
    }

    private function establish(array $row): void
    {
        session_regenerate_id(true);
        $_SESSION = [
            'user_id' => (int)$row['id'],
            'username' => $row['username'],
            'version' => (int)$row['auth_version'],
            'last_seen' => time(),
        ];
        $this->current = $row;
    }

    public function login(string $identity, string $password, bool $remember): bool
    {
        return $this->limiter->attempt($_SERVER['REMOTE_ADDR'], function () use ($identity, $password, $remember) {
            return $this->verifyLogin($identity, $password, $remember);
        });
    }

    private function verifyLogin(string $identity, string $password, bool $remember): bool
    {
        $row = str_contains($identity, '@')
            ? $this->users->findByEmail($identity) : $this->users->findByUsername($identity);
        if (!$row || strlen($password) > 72 || str_contains($password, chr(0)) || !password_verify($password, $row['password'])) return false;
        $this->establish($row);
        if ($remember) $this->rememberMe();
        else {
            $this->users->forget($row['id']);
            self::clearRemember();
        }
        return true;
    }

    public function user(): ?array
    {
        return $this->current;
    }

    public function check(): bool
    {
        if ($this->current) return true;
        if (isset($_SESSION['user_id'])) {
            $row = $this->users->find($_SESSION['user_id']);
            if ($row && (int)$row['auth_version'] === $_SESSION['version']
                && time() - $_SESSION['last_seen'] < self::IDLE) {
                $_SESSION['last_seen'] = time();
                $this->current = $row;
                return true;
            }
            $_SESSION = [];
            session_regenerate_id(true);
            if ($_SERVER['REQUEST_METHOD'] === 'POST') return false;
        }
        return $this->validateRememberMe();
    }

    public static function clearRemember(): void
    {
        setcookie(self::COOKIE, '', ['expires'=>1] + Security::cookie());
    }

    public function rememberMe(): void
    {
        $id = $_SESSION['user_id'];
        $token = bin2hex(random_bytes(32));
        $expires = time() + 30 * 86400;
        $this->users->remember($id, hash('sha256', $token), $expires, $_SESSION['version']);
        setcookie(self::COOKIE, "$id:$token", ['expires'=>$expires] + Security::cookie());
    }

    public function validateRememberMe(): bool
    {
        $value = $_COOKIE[self::COOKIE] ?? '';
        if (!$value) return false;
        if (is_string($value) && preg_match('/^([1-9][0-9]{0,9}):([a-f0-9]{64})$/D', $value, $parts)) {
            $row = $this->users->find((int)$parts[1]);
            $hash = hash('sha256', $parts[2]);
            if ($row && $row['remember_expires'] > time() && hash_equals((string)$row['remember_token'], $hash)) {
                $next = bin2hex(random_bytes(32));
                if ($this->users->rotate($row['id'], $hash, hash('sha256', $next))) {
                    $this->establish($row);
                    setcookie(self::COOKIE, $row['id'].':'.$next, ['expires'=>(int)$row['remember_expires']] + Security::cookie());
                    return true;
                }
            }
        }
        self::clearRemember();
        return false;
    }

    public function logout(): void
    {
        if (isset($_SESSION['user_id'])) $this->users->forget($_SESSION['user_id']);
        self::clearRemember();
        $_SESSION = [];
        $this->current = null;
        setcookie(session_name(), '', ['expires'=>1] + Security::cookie());
        session_destroy();
        header('Location: login', true, 303);
        exit;
    }
}
