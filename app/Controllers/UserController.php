<?php
class UserController extends CrudController {
    protected string $page = 'users', $title = 'Users-ka';
    protected ?array $filter = ['role', 'Role', ['admin' => 'admin', 'staff' => 'staff', 'passenger' => 'passenger']];
    protected function model(): Model { return new User(); }
    protected function columns(): array { return ['fullname' => 'Magac', 'email' => 'Email', 'role' => 'Role']; }
    protected function fields(): array {
        return ['fullname' => ['Magaca', 'text'], 'email' => ['Email', 'email'], 'password' => ['Password', 'password'],
                'role' => ['Role', 'select', $this->filter[2]]];
    }
    protected function check(array &$d, ?int $id): ?string {
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) return 'Email khaldan';
        if ($id === (int) $_SESSION['user']['id'] && $d['role'] !== 'admin') return 'Naftaada kama qaadi kartid admin';
        if (!$id || $d['password'] !== '') {
            if (strlen($d['password']) < 6) return 'Password ugu yaraan 6 xaraf';
            $d['password'] = password_hash($d['password'], PASSWORD_DEFAULT);
        } else unset($d['password']);
        return null;
    }
    public function delete(): void {
        if ((int) ($_GET['id'] ?? 0) === (int) $_SESSION['user']['id']) { flash('Naftaada ma tirtiri kartid', 'danger'); redirect('users'); }
        parent::delete();
    }
}
