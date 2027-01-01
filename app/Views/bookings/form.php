<h2><?= $id ? 'Wax ka beddel tigidhka' : 'Jar tigidh' ?></h2>
<form method="post" class="card card-body shadow-sm d-grid gap-3" action="<?= url('bookings', $id ? 'update' : 'store', $id ? ['id' => $id] : []) ?>">
  <?= csrf() ?>
  <label>Safar
    <select class="form-select" name="schedule_id" required
      onchange="location.href='<?= url('bookings', $id ? 'edit' : 'create', $id ? ['id' => $id] : []) ?>&schedule_id=' + this.value" <?= $id ? 'disabled' : '' ?>>
      <option value="">Dooro safar</option>
      <?php foreach ($fields['schedule_id'][2] as $v => $text): ?><option value="<?= $v ?>" <?= ($row['schedule_id'] ?? '') == $v ? 'selected' : '' ?>><?= e($text) ?></option><?php endforeach ?>
    </select></label>
  <?php if ($id): ?><input type="hidden" name="schedule_id" value="<?= e($row['schedule_id']) ?>"><?php endif ?>
  <div id="seats"><?php for ($n = 1; $n <= $capacity; $n++): ?>
    <label class="seat-box"><input type="radio" name="seat_number" value="<?= $n ?>" required
      <?= in_array($n, $taken) ? 'disabled' : '' ?> <?= ($row['seat_number'] ?? 0) == $n ? 'checked' : '' ?>><span><?= $n ?></span></label>
  <?php endfor ?></div>
  <?php foreach (array_slice($fields, 2) as $name => $f): ?>
    <label><?= e($f[0]) ?>
    <?php if ($f[1] === 'select'): ?><select class="form-select" name="<?= $name ?>">
      <?php foreach ($f[2] as $v): ?><option <?= ($row[$name] ?? '') === $v ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach ?></select>
    <?php else: ?><input class="form-control" name="<?= $name ?>" value="<?= e($row[$name] ?? '') ?>" required><?php endif ?></label>
  <?php endforeach ?>
  <div><button class="btn btn-primary">Save</button> <a class="btn btn-link" href="<?= url('bookings') ?>">Ka noqo</a></div>
</form>
