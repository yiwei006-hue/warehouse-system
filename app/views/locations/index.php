<?php
/** @var array $locations */
/** @var string $q */
/** @var string $type */
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Locations</h1>
  <a class="btn btn-primary" href="<?php echo e(url('index.php?r=locations/create')); ?>">New location</a>
</div>

<form class="row g-2 mb-3" method="get" action="<?php echo e(url('index.php')); ?>">
  <input type="hidden" name="r" value="locations/index">
  <div class="col-md-5">
    <input class="form-control" name="q" value="<?php echo e($q); ?>" placeholder="Search warehouse/code/name">
  </div>
  <div class="col-md-3">
    <select class="form-select" name="type">
      <option value="">All types</option>
      <?php foreach (['RECEIVING','STORAGE','PICK','PACK','SHIPPING'] as $t): ?>
        <option value="<?php echo e($t); ?>" <?php echo ($type === $t) ? 'selected' : ''; ?>><?php echo e($t); ?></option>
      <?php endforeach; ?>
    </select>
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
          <th>Code</th>
          <th>Name</th>
          <th>Type</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($locations as $l): ?>
          <tr>
            <td><?php echo e((string)$l['warehouse_code']); ?></td>
            <td><?php echo e((string)$l['code']); ?></td>
            <td><?php echo e((string)($l['name'] ?? '')); ?></td>
            <td><span class="badge text-bg-light border"><?php echo e((string)$l['type']); ?></span></td>
            <td>
              <?php if ((int)$l['is_active'] === 1): ?>
                <span class="badge text-bg-success">Active</span>
              <?php else: ?>
                <span class="badge text-bg-secondary">Inactive</span>
              <?php endif; ?>
            </td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="<?php echo e(url('index.php?r=locations/edit&id=' . (int)$l['id'])); ?>">Edit</a>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (count($locations) === 0): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">No locations</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

