<?php
/** @var array $rows */
/** @var string $q */
/** @var array $warehouses */
/** @var string $warehouse */
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Inventory Report</h1>
</div>

<form class="row g-2 mb-3" method="get" action="<?php echo e(url('index.php')); ?>">
  <input type="hidden" name="r" value="reports/inventory">
  <div class="col-md-3">
    <select class="form-select" name="warehouse">
      <option value="">All warehouses</option>
      <?php foreach ($warehouses as $w): ?>
        <option value="<?php echo e((string)$w['code']); ?>" <?php echo ($warehouse === (string)$w['code']) ? 'selected' : ''; ?>>
          <?php echo e((string)$w['code']); ?> - <?php echo e((string)$w['name']); ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-6">
    <input class="form-control" name="q" value="<?php echo e($q); ?>" placeholder="Search SKU / product / barcode / location">
  </div>
  <div class="col-auto">
    <button class="btn btn-outline-secondary" type="submit">Filter</button>
  </div>
</form>

<div class="card">
  <div class="table-responsive">
    <table class="table table-striped table-hover mb-0">
      <thead>
        <tr>
          <th>Warehouse</th>
          <th>Location</th>
          <th>Type</th>
          <th>SKU</th>
          <th>Product</th>
          <th class="text-end">Qty</th>
          <th>Updated</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?php echo e((string)$r['warehouse_code']); ?></td>
            <td><?php echo e((string)$r['location_code']); ?></td>
            <td><span class="badge text-bg-light border"><?php echo e((string)$r['location_type']); ?></span></td>
            <td><?php echo e((string)$r['sku']); ?></td>
            <td><?php echo e((string)$r['product_name']); ?></td>
            <td class="text-end"><?php echo e((string)$r['qty']); ?></td>
            <td class="text-muted"><?php echo e((string)$r['updated_at']); ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (count($rows) === 0): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">No inventory records</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

