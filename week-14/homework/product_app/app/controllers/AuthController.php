<?php
final class AuthController
{
    public function __construct(private Auth $auth, private UserModel $users) {}

    public static function email(): string
    {
        $email = field($_POST, 'email');
        if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new DomainException('Enter a valid email address up to 100 characters.');
        }
        return $email;
    }

    public static function password(): string
    {
        $password = secret('password');
        if (mb_strlen($password) < 8 || strlen($password) > 72 || str_contains($password, chr(0))) {
            throw new DomainException('Use at least 8 characters and at most 72 bytes for the password.');
        }
        if ($password !== secret('confirm_password')) throw new DomainException('The passwords do not match.');
        return $password;
    }

    public function register(): void
    {
        $username = field($_POST, 'username');
        $old = ['username'=>$username, 'email'=>field($_POST,'email')];
        try {
            if (!preg_match('/^[a-zA-Z0-9_.-]{1,50}$/D', $username)) {
                throw new DomainException('Use 1 to 50 letters, numbers, dots, underscores or hyphens.');
            }
            $email = self::email();
            $password = self::password();
            if ($this->users->findByUsername($username)) throw new DomainException('That username is taken.');
            if ($this->users->findByEmail($email)) throw new DomainException('That email is already registered.');
            $this->users->create($username, $email, $password);
        } catch (DomainException $e) {
            redirectTo('register', $e->getMessage(), true, $old);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') throw $e;
            redirectTo('register', 'That username or email is already registered.', true, $old);
        }
        redirectTo('login', 'Account created. Log in with your new password.', false, ['identity'=>$username]);
    }

    public function login(): void
    {
        $identity = field($_POST, 'identity');
        try {
            $ok = $this->auth->login($identity, secret('password'), isset($_POST['remember_me']));
        } catch (LoginBlocked $e) {
            header('Retry-After: '.$e->seconds);
            http_response_code(429);
            $section = 'auth';
            $action = 'login';
            $flash = ['message'=>$e->getMessage(), 'error'=>true];
            $old = compact('identity');
            require APP.'/views/layout.php';
            return;
        }
        if (!$ok) redirectTo('login', 'Incorrect username, email or password.', true, compact('identity'));
        redirectTo('./?s=products', 'Welcome back, '.$_SESSION['username'].'.');
    }
}
