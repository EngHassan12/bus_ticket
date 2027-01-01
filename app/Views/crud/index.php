<div class="d-flex justify-content-between mb-3"><h2><?= e($title) ?></h2>
  <a class="btn btn-primary align-self-center" href="<?= url($page, 'create') ?>">+ Ku dar</a></div>
<?php if (role() !== 'passenger'): ?>
<form class="d-flex flex-wrap gap-2 mb-3">
  <input type="hidden" name="page" value="<?= e($page) ?>">
  <input class="form-control w-auto" name="q" value="<?= e($q) ?>" placeholder="Raadi...">
  <?php if ($filter): ?><select class="form-select w-auto" name="f"><option value=""><?= e($filter[1]) ?>: dhammaan</option>
    <?php foreach ($filter[2] as $v): ?><option <?= $f === $v ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach ?></select><?php endif ?>
  <button class="btn btn-outline-primary">Raadi</button>
</form>
<?php endif ?>
<div class="card shadow-sm table-responsive"><table class="table table-hover align-middle mb-0">
  <thead><tr><?php foreach ($columns as $label): ?><th><?= e($label) ?></th><?php endforeach ?><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?><tr>
    <?php foreach ($columns as $c => $label): ?><td><?= e($r[$c]) ?></td><?php endforeach ?>
    <td class="text-nowrap">
      <?php if (role() !== 'passenger'): ?><a class="btn btn-sm btn-outline-primary" href="<?= url($page, 'edit', ['id' => $r['id']]) ?>">Edit</a><?php endif ?>
      <?php if ($page === 'bookings' && role() !== 'passenger' && $r['payment_status'] === 'unpaid' && $r['status'] === 'confirmed'): ?>
        <form class="d-inline" method="post" action="<?= url($page, 'pay', ['id' => $r['id']]) ?>"><?= csrf() ?><button class="btn btn-sm btn-success">Bixiyay</button></form><?php endif ?>
      <?php if (role() !== 'passenger' || ($r['status'] === 'confirmed' && $r['payment_status'] === 'unpaid')): ?>
        <form class="d-inline" method="post" action="<?= url($page, 'delete', ['id' => $r['id']]) ?>" onsubmit="return confirm('Ma hubtaa?')"><?= csrf() ?>
          <button class="btn btn-sm btn-outline-danger"><?= role() === 'passenger' ? 'Jooji' : 'Delete' ?></button></form><?php endif ?>
    </td></tr>
  <?php endforeach ?>
  <?php if (!$rows): ?><tr><td colspan="9" class="text-center">Wax xog ah lama helin</td></tr><?php endif ?>
  </tbody></table></div>
