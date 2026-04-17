<?php

declare(strict_types=1);

final class ProductsController
{
    private const MAX_IMAGE_BYTES = 2097152; // 2MB

    public function indexAction(): void
    {
        Auth::requireAnyRole(['admin']);

        $q = trim((string)($_GET['q'] ?? ''));

        if ($q !== '') {
            $products = DB::select('
                SELECT id, sku, name, barcode, image_path, unit, is_active, updated_at
                FROM products
                WHERE sku LIKE ? OR name LIKE ? OR barcode LIKE ?
                ORDER BY updated_at DESC
                LIMIT 200
            ', ['%' . $q . '%', '%' . $q . '%', '%' . $q . '%']);
        } else {
            $products = DB::select('
                SELECT id, sku, name, barcode, image_path, unit, is_active, updated_at
                FROM products
                ORDER BY updated_at DESC
                LIMIT 200
            ');
        }

        View::render('products/index', [
            'title' => 'Products',
            'products' => $products,
            'q' => $q,
        ]);
    }

    public function createAction(): void
    {
        Auth::requireAnyRole(['admin']);

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sku = trim((string)($_POST['sku'] ?? ''));
            $name = trim((string)($_POST['name'] ?? ''));
            $barcode = trim((string)($_POST['barcode'] ?? ''));
            $unit = trim((string)($_POST['unit'] ?? 'pcs'));

            if ($sku === '' || $name === '') {
                $error = 'SKU and name are required.';
            } else {
                try {
                    $productId = DB::insert(
                        'INSERT INTO products (sku, name, barcode, unit, is_active) VALUES (?, ?, ?, ?, 1)',
                        [$sku, $name, ($barcode === '' ? null : $barcode), ($unit === '' ? 'pcs' : $unit)]
                    );

                    $newPath = $this->handleImageUpload($productId, null);
                    if ($newPath !== null) {
                        DB::execute('UPDATE products SET image_path=? WHERE id=?', [$newPath, $productId]);
                    }

                    flash_set('success', 'Product created.');
                    redirect(url('index.php?r=products/index'));
                } catch (Throwable $e) {
                    $error = 'Failed to create product. SKU/Barcode may already exist.';
                }
            }
        }

        View::render('products/form', [
            'title' => 'Create Product',
            'mode' => 'create',
            'error' => $error,
            'product' => ['sku' => '', 'name' => '', 'barcode' => '', 'image_path' => '', 'unit' => 'pcs', 'is_active' => 1],
        ]);
    }

    public function editAction(): void
    {
        Auth::requireAnyRole(['admin']);

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo "Bad request";
            exit;
        }

        $product = DB::one('SELECT id, sku, name, barcode, image_path, unit, is_active FROM products WHERE id = ?', [$id]);
        if (!$product) {
            http_response_code(404);
            echo "Not found";
            exit;
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sku = trim((string)($_POST['sku'] ?? ''));
            $name = trim((string)($_POST['name'] ?? ''));
            $barcode = trim((string)($_POST['barcode'] ?? ''));
            $unit = trim((string)($_POST['unit'] ?? 'pcs'));
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            if ($sku === '' || $name === '') {
                $error = 'SKU and name are required.';
            } else {
                try {
                    DB::execute('
                        UPDATE products
                        SET sku = ?, name = ?, barcode = ?, unit = ?, is_active = ?
                        WHERE id = ?
                    ', [$sku, $name, ($barcode === '' ? null : $barcode), ($unit === '' ? 'pcs' : $unit), $isActive, $id]);

                    $newPath = $this->handleImageUpload($id, (string)($product['image_path'] ?? ''));
                    if ($newPath !== null) {
                        DB::execute('UPDATE products SET image_path=? WHERE id=?', [$newPath, $id]);
                    }

                    flash_set('success', 'Product updated.');
                    redirect(url('index.php?r=products/index'));
                } catch (Throwable $e) {
                    $error = 'Failed to update product. SKU/Barcode may already exist.';
                }
            }
        }

        View::render('products/form', [
            'title' => 'Edit Product',
            'mode' => 'edit',
            'error' => $error,
            'product' => $product,
        ]);
    }

    private function handleImageUpload(int $productId, ?string $oldPath): ?string
    {
        if (!isset($_FILES['image'])) {
            return null;
        }

        $f = $_FILES['image'];
        if (!is_array($f) || !isset($f['error'])) {
            return null;
        }

        if ((int)$f['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ((int)$f['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Image upload failed (code ' . (int)$f['error'] . ').');
        }

        $tmp = (string)$f['tmp_name'];
        $size = (int)($f['size'] ?? 0);
        if ($size <= 0 || $size > self::MAX_IMAGE_BYTES) {
            throw new RuntimeException('Image too large. Max 2MB.');
        }

        $info = @getimagesize($tmp);
        if (!$info || empty($info['mime'])) {
            throw new RuntimeException('Invalid image file.');
        }

        $mime = (string)$info['mime'];
        $ext = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => null,
        };
        if ($ext === null) {
            throw new RuntimeException('Only JPG/PNG/WEBP images are allowed.');
        }

        $projectRoot = dirname(__DIR__, 2);
        $publicDir = $projectRoot . '/public';
        $destDir = $publicDir . '/uploads/products/' . $productId;
        if (!is_dir($destDir)) {
            if (!mkdir($destDir, 0775, true) && !is_dir($destDir)) {
                throw new RuntimeException('Failed to create upload directory.');
            }
        }

        $filename = 'img_' . date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $destAbs = $destDir . '/' . $filename;
        if (!move_uploaded_file($tmp, $destAbs)) {
            throw new RuntimeException('Failed to save uploaded image.');
        }

        // Delete old image (best-effort) if path looks safe
        if ($oldPath) {
            $oldPath = ltrim($oldPath, '/');
            if (str_starts_with($oldPath, 'uploads/products/')) {
                $oldAbs = $publicDir . '/' . $oldPath;
                if (is_file($oldAbs)) {
                    @unlink($oldAbs);
                }
            }
        }

        return 'uploads/products/' . $productId . '/' . $filename;
    }
}

