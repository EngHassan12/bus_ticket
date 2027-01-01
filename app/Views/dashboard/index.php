<h2>Dashboard</h2>
<div class="row g-3 mb-4"><?php foreach ($cards as $label => $value): ?>
  <div class="col-6 col-md"><div class="card card-body shadow-sm text-center"><small><?= e($label) ?></small><h2><?= e($value) ?></h2></div></div>
<?php endforeach ?></div>
<div class="card card-body shadow-sm"><h5>Tigidhada waddo kasta</h5><canvas id="chart" height="100"></canvas></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chart'), { type: 'bar', data: {
  labels: <?= json_encode(array_column($chart, 'route'), JSON_HEX_TAG) ?>,
  datasets: [{ label: 'Tigidho', data: <?= json_encode(array_column($chart, 'total')) ?>, backgroundColor: '#0d47a1' }] } });
</script>
