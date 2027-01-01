<!DOCTYPE html>
<html lang="so">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bus Ticket System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark px-3">
  <a class="navbar-brand" href="index.php">Bus Ticket</a>
  <?php if (role()): ?>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="menu">
    <div class="navbar-nav me-auto">
      <?php $menu = ['admin' => ['dashboard', 'buses', 'routes', 'schedules', 'bookings', 'users', 'reports'],
                     'staff' => ['dashboard', 'bookings', 'reports'], 'passenger' => ['bookings']][role()];
      foreach ($menu as $m): ?><a class="nav-link text-white" href="<?= url($m) ?>"><?= ucfirst($m) ?></a><?php endforeach ?>
      <a class="nav-link text-white" href="<?= url('auth', 'account') ?>">Account</a>
    </div>
    <form method="post" action="<?= url('auth', 'logout') ?>"><?= csrf() ?><button class="btn btn-sm btn-light">Logout</button></form>
  </div>
  <?php endif ?>
</nav>
<main class="container py-4">
<?php if (isset($_SESSION['flash'])): [$type, $msg] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="alert alert-<?= e($type) ?>"><?= e($msg) ?></div>
<?php endif ?>
