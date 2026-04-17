<?php
/** @var string $mode */
/** @var array $product */
/** @var string|null $error */
$isEdit = ($mode === 'edit');
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0"><?php echo e($isEdit ? 'Edit Product' : 'Create Product'); ?></h1>
  <a class="btn btn-outline-secondary" href="<?php echo e(url('index.php?r=products/index')); ?>">Back</a>
</div>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?php echo e($error); ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post" action="" enctype="multipart/form-data">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">SKU</label>
          <input class="form-control" name="sku" value="<?php echo e((string)($product['sku'] ?? '')); ?>" required>
        </div>
        <div class="col-md-8">
          <label class="form-label">Name</label>
          <input class="form-control" name="name" value="<?php echo e((string)($product['name'] ?? '')); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Barcode (optional)</label>
          <input class="form-control" name="barcode" value="<?php echo e((string)($product['barcode'] ?? '')); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Product Image (optional)</label>
          <input class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp">
          <div class="form-text">Allowed: JPG/PNG/WEBP, max 2MB.</div>
          <?php if (!empty($product['image_path'])): ?>
            <div class="mt-2">
              <img src="<?php echo e(url((string)$product['image_path'])); ?>" alt="Product image" style="max-height:120px; border:1px solid #eee; border-radius:6px;">
            </div>
          <?php endif; ?>
        </div>
        <div class="col-md-3">
          <label class="form-label">Unit</label>
          <input class="form-control" name="unit" value="<?php echo e((string)($product['unit'] ?? 'pcs')); ?>">
        </div>
        <div class="col-md-3 d-flex align-items-end">
          <?php if ($isEdit): ?>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="is_active" name="is_active" <?php echo ((int)($product['is_active'] ?? 1) === 1) ? 'checked' : ''; ?>>
              <label class="form-check-label" for="is_active">Active</label>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="mt-3">
        <button class="btn btn-primary" type="submit"><?php echo e($isEdit ? 'Save changes' : 'Create'); ?></button>
      </div>
    </form>
  </div>
</div>

