<?php
class AuthController extends Controller {
    private function input(string $k): string { return trim((string) ($_POST[$k] ?? '')); }
    public function login(): void { $this->view('auth/login'); }
    public function register(): void { $this->view('auth/register'); }
    public function account(): void { $this->view('auth/account'); }
    public function authenticate(): void {
        $u = (new User())->byEmail($this->input('email'));
        if (!$u || !password_verify((string) ($_POST['password'] ?? ''), $u['password'])) {
            flash('Email ama password khaldan', 'danger'); redirect('auth', 'login');
        }
        session_regenerate_id(true); $_SESSION['user'] = $u;
        redirect($u['role'] === 'passenger' ? 'bookings' : 'dashboard');
    }
    // Is diiwaangelin: role-ku waa passenger oo keliya
    public function store(): void {
        $d = ['fullname' => $this->input('fullname'), 'email' => $this->input('email')]; $pw = (string) ($_POST['password'] ?? '');
        if ($d['fullname'] === '' || !filter_var($d['email'], FILTER_VALIDATE_EMAIL) || strlen($pw) < 6 || (new User())->byEmail($d['email'])) {
            flash('Hubi magaca, email-ka (mid cusub) iyo password 6+ xaraf', 'danger'); redirect('auth', 'register');
        }
        (new User())->create($d + ['password' => password_hash($pw, PASSWORD_DEFAULT), 'role' => 'passenger']);
        flash('Waad is diiwaangelisay, hadda soo gal'); redirect('auth', 'login');
    }
    public function updateAccount(): void {
        $d = ['fullname' => $this->input('fullname')]; $pw = (string) ($_POST['password'] ?? '');
        if ($d['fullname'] === '' || ($pw !== '' && strlen($pw) < 6)) {
            flash('Magaca geli; password-ku waa 6+ xaraf', 'danger'); redirect('auth', 'account');
        }
        if ($pw !== '') {
            if (!password_verify((string) ($_POST['current'] ?? ''), $_SESSION['user']['password'])) {
                flash('Password-kii hore waa khaldan yahay', 'danger'); redirect('auth', 'account');
            }
            $d['password'] = password_hash($pw, PASSWORD_DEFAULT);
        }
        (new User())->update($_SESSION['user']['id'], $d);
        flash('Account-ka waa la cusbooneysiiyay'); redirect('auth', 'account');
    }
    public function logout(): void { $_SESSION = []; session_destroy(); redirect('auth', 'login'); }
}
