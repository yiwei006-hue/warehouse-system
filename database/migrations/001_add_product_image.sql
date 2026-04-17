-- Run this on existing DB (wms) to add product image support
ALTER TABLE products
  ADD COLUMN image_path VARCHAR(255) NULL AFTER barcode;

