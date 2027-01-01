<h2>Warbixinno</h2>
<form class="d-flex flex-wrap gap-2 mb-3">
  <input type="hidden" name="page" value="reports">
  <input class="form-control w-auto" type="date" name="from" value="<?= e($from) ?>">
  <input class="form-control w-auto" type="date" name="to" value="<?= e($to) ?>">
  <select class="form-select w-auto" name="pay"><option value="">Lacag: dhammaan</option>
    <option <?= $pay === 'paid' ? 'selected' : '' ?>>paid</option><option <?= $pay === 'unpaid' ? 'selected' : '' ?>>unpaid</option></select>
  <button class="btn btn-primary">Tus</button>
  <?php foreach (['csv', 'pdf'] as $type): ?><a class="btn btn-outline-primary" href="<?= url('reports', $type, compact('from', 'to', 'pay')) ?>"><?= strtoupper($type) ?></a><?php endforeach ?>
</form>
<div class="card shadow-sm table-responsive"><table class="table mb-0">
  <thead><tr><?php foreach ($heads as $h): ?><th><?= e($h) ?></th><?php endforeach ?></tr></thead>
  <tbody><?php foreach ($rows as $r): ?><tr><?php foreach ($heads as $k => $h): ?><td><?= e($r[$k]) ?></td><?php endforeach ?></tr><?php endforeach ?></tbody>
</table></div>
