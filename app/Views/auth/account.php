<form method="post" action="<?= url('auth', 'updateAccount') ?>" class="auth-box card card-body shadow d-grid gap-3">
  <h2>Account-kayga</h2><?= csrf() ?>
  <div><?= e($_SESSION['user']['email']) ?></div>
  <input class="form-control" name="fullname" value="<?= e($_SESSION['user']['fullname']) ?>" required>
  <input class="form-control" type="password" name="current" placeholder="Password-kii hore">
  <input class="form-control" type="password" name="password" placeholder="Password cusub (ikhtiyaari)">
  <button class="btn btn-primary">Save</button>
</form>
