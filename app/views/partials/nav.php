<?php
$user = Auth::user();
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?php echo e(url('index.php?r=dashboard/index')); ?>">
      <span><?php echo e(config('app.name', 'WMS')); ?></span>
      <span class="small text-white-50">Warehouse Management System</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if ($user): ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo e(url('index.php?r=dashboard/index')); ?>">Dashboard</a></li>
          <?php if (Auth::hasRole('admin')): ?>
            <li class="nav-item"><a class="nav-link" href="<?php echo e(url('index.php?r=products/index')); ?>">Products</a></li>
            <li class="nav-item"><a class="nav-link" href="<?php echo e(url('index.php?r=locations/index')); ?>">Locations</a></li>
          <?php endif; ?>
          <?php if (Auth::hasRole('admin') || Auth::hasRole('staff')): ?>
            <li class="nav-item"><a class="nav-link" href="<?php echo e(url('index.php?r=inventory/in')); ?>">Stock In</a></li>
            <li class="nav-item"><a class="nav-link" href="<?php echo e(url('index.php?r=inventory/move')); ?>">Move</a></li>
          <?php endif; ?>
          <?php if (Auth::hasRole('admin') || Auth::hasRole('shipper')): ?>
            <li class="nav-item"><a class="nav-link" href="<?php echo e(url('index.php?r=inventory/out')); ?>">Stock Out</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo e(url('index.php?r=reports/inventory')); ?>">Reports</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo e(url('index.php?r=scanlogs/index')); ?>">Scan Logs</a></li>
        <?php endif; ?>
      </ul>

      <ul class="navbar-nav ms-auto">
        <?php if ($user): ?>
          <li class="nav-item"><span class="navbar-text text-white-50 me-3"><?php echo e($user['full_name']); ?></span></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo e(url('index.php?r=auth/logout')); ?>">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo e(url('index.php?r=auth/login')); ?>">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

