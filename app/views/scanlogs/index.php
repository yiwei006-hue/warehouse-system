<?php
/** @var array $rows */
/** @var string $q */
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Scan Logs</h1>
</div>

<form class="row g-2 mb-3" method="get" action="<?php echo e(url('index.php')); ?>">
  <input type="hidden" name="r" value="scanlogs/index">
  <div class="col-md-6">
    <input class="form-control" name="q" value="<?php echo e($q); ?>" placeholder="Search barcode / user / SKU / location">
  </div>
  <div class="col-auto">
    <button class="btn btn-outline-secondary" type="submit">Search</button>
  </div>
</form>

<div class="card">
  <div class="table-responsive">
    <table class="table table-striped table-hover mb-0">
      <thead>
        <tr>
          <th>Time</th>
          <th>User</th>
          <th>Event</th>
          <th>Barcode</th>
          <th>SKU</th>
          <th>Product</th>
          <th>Location</th>
          <th>Tx</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td class="text-muted"><?php echo e((string)$r['created_at']); ?></td>
            <td><?php echo e((string)$r['full_name']); ?> <span class="text-muted small">(<?php echo e((string)$r['email']); ?>)</span></td>
            <td><span class="badge text-bg-light border"><?php echo e((string)$r['event_type']); ?></span></td>
            <td><?php echo e((string)$r['barcode']); ?></td>
            <td><?php echo e((string)($r['sku'] ?? '')); ?></td>
            <td><?php echo e((string)($r['product_name'] ?? '')); ?></td>
            <td><?php echo e((string)($r['location_code'] ?? '')); ?></td>
            <td><?php echo e((string)($r['tx_id'] ?? '')); ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (count($rows) === 0): ?>
          <tr><td colspan="8" class="text-center text-muted py-4">No scan logs</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

