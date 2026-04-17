<?php
/** @var string|null $error */
/** @var array $products */
/** @var array $locations */
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Move Stock</h1>
</div>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?php echo e($error); ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post" action="">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Reference No (optional)</label>
          <input class="form-control" name="reference_no" placeholder="MOVE-0001">
        </div>
        <div class="col-md-8">
          <label class="form-label">Note (optional)</label>
          <input class="form-control" name="note" placeholder="Internal transfer">
        </div>

        <div class="col-md-6">
          <label class="form-label">Product</label>
          <select class="form-select" name="product_id" required>
            <option value="">Select...</option>
            <?php foreach ($products as $p): ?>
              <option value="<?php echo e((string)$p['id']); ?>">
                <?php echo e((string)$p['sku']); ?> - <?php echo e((string)$p['name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Qty</label>
          <input class="form-control" name="qty" type="number" step="0.0001" min="0.0001" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Scan Barcode (optional)</label>
          <input class="form-control" name="barcode" id="barcodeInput" placeholder="Scan then Enter">
        </div>

        <div class="col-md-6">
          <label class="form-label">From Location</label>
          <select class="form-select" name="from_location_id" required>
            <option value="">Select...</option>
            <?php foreach ($locations as $l): ?>
              <option value="<?php echo e((string)$l['id']); ?>"><?php echo e((string)$l['label']); ?> (<?php echo e((string)$l['type']); ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">To Location</label>
          <select class="form-select" name="to_location_id" required>
            <option value="">Select...</option>
            <?php foreach ($locations as $l): ?>
              <option value="<?php echo e((string)$l['id']); ?>"><?php echo e((string)$l['label']); ?> (<?php echo e((string)$l['type']); ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="mt-3">
        <button class="btn btn-primary" type="submit">Post Move</button>
      </div>
    </form>
  </div>
</div>

<script>
  (function() {
    const el = document.getElementById('barcodeInput');
    if (el) el.focus();
  })();
</script>

