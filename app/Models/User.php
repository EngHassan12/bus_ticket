<?php
class User extends Model {
    protected string $table = 'users';
    public array $search = ['fullname', 'email'];
    public function byEmail(string $email): ?array {
        return $this->run('SELECT * FROM users WHERE email = ?', [$email])->fetch() ?: null;
    }
}
