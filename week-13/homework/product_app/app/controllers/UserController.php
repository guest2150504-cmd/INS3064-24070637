<?php
final class UserController
{
    public function __construct(private UserModel $users) {}

    public function update(array $user, string $action): void
    {
        $id = $user['id'];
        try {
            if ($action === 'profile') {
                $email = AuthController::email();
                $existing = $this->users->findByEmail($email);
                if ($existing && $existing['id'] !== $id) throw new DomainException('This email is already in use.');
                $this->users->updateEmail($id, $email);
                redirectTo('?s=profile', 'Your email has been updated.');
            }
            $current = secret('current_password');
            if (strlen($current) > 72 || str_contains($current, chr(0)) || !password_verify($current, $user['password'])) {
                throw new DomainException('The current password is incorrect.');
            }
            $password = AuthController::password();
            if ($password === $current) throw new DomainException('Choose a different new password.');
            $this->users->updatePassword($id, $password);
            Auth::clearRemember();
            session_regenerate_id(true);
            $_SESSION['version']++;
            unset($_SESSION['csrf_token']);
            redirectTo('?s=profile', 'Password changed. Other sessions and remembered logins have expired.');
        } catch (DomainException $e) {
            redirectTo('?s='.$action, $e->getMessage(), true);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') throw $e;
            redirectTo('?s=profile', 'This email is already in use.', true);
        }
    }
}
