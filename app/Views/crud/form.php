<h2><?= e($title) ?></h2>
<form method="post" class="card card-body shadow-sm d-grid gap-3" action="<?= url($page, $id ? 'update' : 'store', $id ? ['id' => $id] : []) ?>">
  <?= csrf() ?>
  <?php foreach ($fields as $name => $f): ?>
    <label><?= e($f[0]) ?>
    <?php if ($f[1] === 'select'): ?>
      <select class="form-select" name="<?= $name ?>" required><option value="">Dooro</option>
      <?php foreach ($f[2] as $v => $text): ?><option value="<?= e($v) ?>" <?= (string) ($row[$name] ?? '') === (string) $v ? 'selected' : '' ?>><?= e($text) ?></option><?php endforeach ?></select>
    <?php else: ?>
      <input class="form-control" type="<?= $f[1] ?>" name="<?= $name ?>" step="any"
        value="<?= $f[1] === 'password' ? '' : e($row[$name] ?? '') ?>" <?= $f[1] === 'password' ? 'autocomplete="new-password"' : 'required' ?>>
    <?php endif ?></label>
  <?php endforeach ?>
  <div><button class="btn btn-primary">Save</button> <a class="btn btn-link" href="<?= url($page) ?>">Ka noqo</a></div>
</form>
