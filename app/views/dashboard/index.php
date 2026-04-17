<?php
/** @var array $user */
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3 mb-1">Dashboard</h1>
    <div class="text-muted">Welcome, <?php echo e($user['full_name'] ?? ''); ?>.</div>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <div class="text-muted small mb-1">Roles</div>
        <div class="fw-semibold"><?php echo e(implode(', ', $user['roles'] ?? [])); ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <div class="text-muted small mb-2">Quick actions</div>
        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-outline-primary btn-sm" href="<?php echo e(url('index.php?r=inventory/in')); ?>">Stock In</a>
          <a class="btn btn-outline-primary btn-sm" href="<?php echo e(url('index.php?r=inventory/out')); ?>">Stock Out</a>
          <a class="btn btn-outline-primary btn-sm" href="<?php echo e(url('index.php?r=inventory/move')); ?>">Move</a>
          <a class="btn btn-outline-secondary btn-sm" href="<?php echo e(url('index.php?r=reports/inventory')); ?>">Inventory Report</a>
          <a class="btn btn-outline-secondary btn-sm" href="<?php echo e(url('index.php?r=scanlogs/index')); ?>">Scan Logs</a>
        </div>
      </div>
    </div>
  </div>
</div>

