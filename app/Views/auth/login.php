<form method="post" action="<?= url('auth', 'authenticate') ?>" class="auth-box card card-body shadow d-grid gap-3">
  <h2 class="text-center">Soo gal</h2><?= csrf() ?>
  <input class="form-control" type="email" name="email" placeholder="Email" required>
  <input class="form-control" type="password" name="password" placeholder="Password" required>
  <button class="btn btn-primary">Login</button>
  <a href="<?= url('auth', 'register') ?>">Is diiwaangeli</a>
</form>
