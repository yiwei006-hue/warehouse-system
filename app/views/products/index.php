<?php
/** @var array $products */
/** @var string $q */
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Products</h1>
  <a class="btn btn-primary" href="<?php echo e(url('index.php?r=products/create')); ?>">New product</a>
</div>

<form class="row g-2 mb-3" method="get" action="<?php echo e(url('index.php')); ?>">
  <input type="hidden" name="r" value="products/index">
  <div class="col-md-6">
    <input class="form-control" name="q" value="<?php echo e($q); ?>" placeholder="Search SKU / name / barcode">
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
          <th style="width:72px;">Photo</th>
          <th>SKU</th>
          <th>Name</th>
          <th>Barcode</th>
          <th>Unit</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
          <tr>
            <td>
              <?php if (!empty($p['image_path'])): ?>
                <img src="<?php echo e(url((string)$p['image_path'])); ?>" alt="Photo" style="height:44px; width:44px; object-fit:cover; border-radius:6px; border:1px solid #eee;">
              <?php else: ?>
                <div class="text-muted small">—</div>
              <?php endif; ?>
            </td>
            <td><?php echo e((string)$p['sku']); ?></td>
            <td><?php echo e((string)$p['name']); ?></td>
            <td><?php echo e((string)($p['barcode'] ?? '')); ?></td>
            <td><?php echo e((string)$p['unit']); ?></td>
            <td>
              <?php if ((int)$p['is_active'] === 1): ?>
                <span class="badge text-bg-success">Active</span>
              <?php else: ?>
                <span class="badge text-bg-secondary">Inactive</span>
              <?php endif; ?>
            </td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="<?php echo e(url('index.php?r=products/edit&id=' . (int)$p['id'])); ?>">Edit</a>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (count($products) === 0): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">No products</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

