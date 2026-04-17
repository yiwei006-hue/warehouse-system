<?php
/** @var string|null $title */
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(($title ?? config('app.name', 'WMS'))); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo e(url('assets/css/app.css')); ?>" rel="stylesheet">
  </head>
  <body class="bg-light">
    <?php View::partial('nav'); ?>
    <main class="container py-4">
      <?php
        $flash = flash_get('success');
        if ($flash): ?>
          <div class="alert alert-success"><?php echo e($flash); ?></div>
      <?php endif; ?>

      <?php
        $flashErr = flash_get('error');
        if ($flashErr): ?>
          <div class="alert alert-danger"><?php echo e($flashErr); ?></div>
      <?php endif; ?>

      <?php require $viewFile; ?>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo e(url('assets/js/app.js')); ?>"></script>
  </body>
</html>

