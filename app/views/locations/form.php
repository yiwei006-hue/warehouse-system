<?php
/** @var string $mode */
/** @var array $location */
/** @var array $warehouses */
/** @var string|null $error */
$isEdit = ($mode === 'edit');
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0"><?php echo e($isEdit ? 'Edit Location' : 'Create Location'); ?></h1>
  <a class="btn btn-outline-secondary" href="<?php echo e(url('index.php?r=locations/index')); ?>">Back</a>
</div>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?php echo e($error); ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post" action="">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Warehouse</label>
          <select class="form-select" name="warehouse_id" required>
            <?php foreach ($warehouses as $w): ?>
              <option value="<?php echo e((string)$w['id']); ?>" <?php echo ((int)$location['warehouse_id'] === (int)$w['id']) ? 'selected' : ''; ?>>
                <?php echo e((string)$w['code']); ?> - <?php echo e((string)$w['name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Code</label>
          <input class="form-control" name="code" value="<?php echo e((string)($location['code'] ?? '')); ?>" required placeholder="A-01-02">
        </div>
        <div class="col-md-4">
          <label class="form-label">Type</label>
          <select class="form-select" name="type" required>
            <?php foreach (['RECEIVING','STORAGE','PICK','PACK','SHIPPING'] as $t): ?>
              <option value="<?php echo e($t); ?>" <?php echo ((string)$location['type'] === $t) ? 'selected' : ''; ?>><?php echo e($t); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-8">
          <label class="form-label">Name (optional)</label>
          <input class="form-control" name="name" value="<?php echo e((string)($location['name'] ?? '')); ?>">
        </div>
        <div class="col-md-4 d-flex align-items-end">
          <?php if ($isEdit): ?>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="is_active" name="is_active" <?php echo ((int)($location['is_active'] ?? 1) === 1) ? 'checked' : ''; ?>>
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

