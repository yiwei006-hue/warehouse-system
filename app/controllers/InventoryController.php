<?php

declare(strict_types=1);

final class InventoryController
{
    public function inAction(): void
    {
        Auth::requireAnyRole(['admin', 'staff']);
        $this->handleTx('IN');
    }

    public function outAction(): void
    {
        Auth::requireAnyRole(['admin', 'shipper']);
        $this->handleTx('OUT');
    }

    public function moveAction(): void
    {
        Auth::requireAnyRole(['admin', 'staff']);
        $this->handleTx('MOVE');
    }

    private function handleTx(string $txType): void
    {
        $userId = (int)Auth::id();

        $products = DB::select('SELECT id, sku, name, barcode FROM products WHERE is_active=1 ORDER BY name LIMIT 500');
        $locations = DB::select('
            SELECT l.id, CONCAT(w.code, " / ", l.code) AS label, l.type
            FROM locations l
            JOIN warehouses w ON w.id = l.warehouse_id
            WHERE l.is_active=1 AND w.is_active=1
            ORDER BY w.code, l.code
        ');

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $referenceNo = trim((string)($_POST['reference_no'] ?? ''));
            $note = trim((string)($_POST['note'] ?? ''));

            $productId = (int)($_POST['product_id'] ?? 0);
            $qty = (float)($_POST['qty'] ?? 0);
            $barcode = trim((string)($_POST['barcode'] ?? ''));

            $fromLocationId = (int)($_POST['from_location_id'] ?? 0);
            $toLocationId = (int)($_POST['to_location_id'] ?? 0);

            if ($productId <= 0 || $qty <= 0) {
                $error = 'Product and qty are required.';
            } else {
                if ($txType === 'IN' && $toLocationId <= 0) $error = 'To location is required.';
                if ($txType === 'OUT' && $fromLocationId <= 0) $error = 'From location is required.';
                if ($txType === 'MOVE' && ($fromLocationId <= 0 || $toLocationId <= 0)) $error = 'From and to locations are required.';
                if ($txType === 'MOVE' && $fromLocationId === $toLocationId) $error = 'From and to locations must be different.';
            }

            if ($error === null) {
                try {
                    DB::begin();

                    $txId = DB::insert('
                        INSERT INTO inventory_tx (tx_type, reference_no, note, status, created_by)
                        VALUES (?, ?, ?, "POSTED", ?)
                    ', [$txType, ($referenceNo === '' ? null : $referenceNo), ($note === '' ? null : $note), $userId]);

                    DB::execute('
                        INSERT INTO inventory_tx_lines (tx_id, product_id, qty, from_location_id, to_location_id, scanned_barcode)
                        VALUES (?, ?, ?, ?, ?, ?)
                    ', [
                        $txId,
                        $productId,
                        $qty,
                        ($fromLocationId > 0 ? $fromLocationId : null),
                        ($toLocationId > 0 ? $toLocationId : null),
                        ($barcode === '' ? null : $barcode),
                    ]);

                    if ($txType === 'IN') {
                        $this->incInventory($productId, $toLocationId, $qty);
                    } elseif ($txType === 'OUT') {
                        $this->decInventory($productId, $fromLocationId, $qty);
                    } else { // MOVE
                        $this->decInventory($productId, $fromLocationId, $qty);
                        $this->incInventory($productId, $toLocationId, $qty);
                    }

                    if ($barcode !== '') {
                        ScanLogger::log($userId, 'TX', $barcode, $productId, ($txType === 'IN' ? $toLocationId : ($fromLocationId ?: null)), $txId, [
                            'tx_type' => $txType,
                            'qty' => $qty,
                        ]);
                    }

                    DB::commit();

                    flash_set('success', $txType . ' transaction posted.');
                    redirect(url('index.php?r=reports/inventory'));
                } catch (Throwable $e) {
                    if (DB::inTransaction()) DB::rollback();
                    $error = $e->getMessage();
                }
            }
        }

        $view = ($txType === 'IN') ? 'inventory/in' : (($txType === 'OUT') ? 'inventory/out' : 'inventory/move');
        $title = ($txType === 'IN') ? 'Stock In' : (($txType === 'OUT') ? 'Stock Out' : 'Move Stock');

        View::render($view, [
            'title' => $title,
            'txType' => $txType,
            'error' => $error,
            'products' => $products,
            'locations' => $locations,
        ]);
    }

    private function incInventory(int $productId, int $locationId, float $qty): void
    {
        DB::execute('
            INSERT INTO inventory (product_id, location_id, qty)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE qty = qty + VALUES(qty)
        ', [$productId, $locationId, $qty]);
    }

    private function decInventory(int $productId, int $locationId, float $qty): void
    {
        $row = DB::one('SELECT qty FROM inventory WHERE product_id=? AND location_id=? FOR UPDATE', [$productId, $locationId]);
        $current = $row ? (float)$row['qty'] : 0.0;
        if ($current < $qty) {
            throw new RuntimeException('Insufficient stock. Current qty: ' . $current);
        }

        DB::execute('
            UPDATE inventory
            SET qty = qty - ?
            WHERE product_id=? AND location_id=?
        ', [$qty, $productId, $locationId]);
    }
}

