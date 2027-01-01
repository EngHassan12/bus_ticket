<form method="post" action="<?= url('auth', 'store') ?>" class="auth-box card card-body shadow d-grid gap-3">
  <h2 class="text-center">Is diiwaangeli</h2><?= csrf() ?>
  <input class="form-control" name="fullname" placeholder="Magaca oo buuxa" required>
  <input class="form-control" type="email" name="email" placeholder="Email" required>
  <input class="form-control" type="password" name="password" placeholder="Password (6+)" minlength="6" required>
  <button class="btn btn-primary">Register</button>
  <a href="<?= url('auth', 'login') ?>">Ku noqo login</a>
</form>
