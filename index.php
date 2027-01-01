<?php
session_start();
require 'config/database.php';
require 'app/helpers.php';
spl_autoload_register(function ($class) {
    foreach (['app/Controllers', 'app/Models'] as $dir) {
        if (file_exists($f = __DIR__ . "/$dir/$class.php")) require $f;
    }
});

$all = ['admin', 'staff', 'passenger']; $office = ['admin', 'staff']; $admin = ['admin'];
$crud = fn(array $r) => array_fill_keys(['index', 'create', 'store', 'edit', 'update', 'delete'], $r);
// page => [Controller, [action => roles]]; null = qof walba
$routes = [
    'auth' => ['AuthController', ['login' => null, 'authenticate' => null, 'register' => null, 'store' => null,
                                  'account' => $all, 'updateAccount' => $all, 'logout' => $all]],
    'dashboard' => ['DashboardController', ['index' => $office]],
    'users'     => ['UserController', $crud($admin)],
    'buses'     => ['BusController', $crud($admin)],
    'routes'    => ['RouteController', $crud($admin)],
    'schedules' => ['ScheduleController', $crud($admin)],
    'bookings'  => ['BookingController', ['index' => $all, 'create' => $all, 'store' => $all, 'delete' => $all,
                                          'edit' => $office, 'update' => $office, 'pay' => $office]],
    'reports'   => ['ReportController', ['index' => $office, 'csv' => $office, 'pdf' => $office]],
];
$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';
if (!is_string($page) || !is_string($action) || !isset($routes[$page]) || !array_key_exists($action, $routes[$page][1])) {
    http_response_code(404); exit('Bogga lama helin');
}
try {
    if (isset($_SESSION['user'])) {   // role-ka cusub isla markiiba
        $_SESSION['user'] = (new User())->find($_SESSION['user']['id']) ?: null;
    }
    $allowed = $routes[$page][1][$action];
    if ($allowed !== null) {
        if (!role()) redirect('auth', 'login');
        if (!in_array(role(), $allowed, true)) {
            if ($page === 'dashboard') redirect('bookings');
            http_response_code(403); exit('Ogolaansho ma lihid');
        }
    }
    $posts = ['authenticate', 'store', 'update', 'updateAccount', 'delete', 'pay', 'logout'];
    if (in_array($action, $posts, true) && ($_SERVER['REQUEST_METHOD'] !== 'POST'
        || !hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['csrf'] ?? '')))) {
        http_response_code(400); exit('Codsi khaldan, dib u load garee bogga');
    }
    (new $routes[$page][0]())->$action();
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    if ($ex->getCode() === '23000') {
        flash('Lama samayn karo: xogtani hore ayey u jirtay ama wax kale ayaa ku xiran', 'danger');
        redirect($page);
    }
    http_response_code(500); echo 'Database khalad. Hubi MySQL iyo config/database.php';
}
