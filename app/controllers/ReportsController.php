<?php

declare(strict_types=1);

final class ReportsController
{
    public function inventoryAction(): void
    {
        Auth::requireAnyRole(['admin', 'staff', 'shipper']);

        $q = trim((string)($_GET['q'] ?? ''));
        $warehouse = trim((string)($_GET['warehouse'] ?? ''));

        $warehouses = DB::select('SELECT id, code, name FROM warehouses WHERE is_active=1 ORDER BY code');

        $sql = '
            SELECT
              w.code AS warehouse_code,
              l.code AS location_code,
              l.type AS location_type,
              p.sku,
              p.name AS product_name,
              i.qty,
              i.updated_at
            FROM inventory i
            JOIN products p ON p.id = i.product_id
            JOIN locations l ON l.id = i.location_id
            JOIN warehouses w ON w.id = l.warehouse_id
            WHERE p.is_active=1 AND l.is_active=1 AND w.is_active=1
        ';
        $where = [];
        $params = [];

        if ($warehouse !== '') {
            $where[] = 'w.code = ?';
            $params[] = $warehouse;
        }
        if ($q !== '') {
            $where[] = '(p.sku LIKE ? OR p.name LIKE ? OR p.barcode LIKE ? OR l.code LIKE ?)';
            $like = '%' . $q . '%';
            $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
        }
        if (count($where) > 0) {
            $sql .= ' AND ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY w.code, l.code, p.sku LIMIT 500';

        $rows = DB::select($sql, $params);

        View::render('reports/inventory', [
            'title' => 'Inventory Report',
            'rows' => $rows,
            'q' => $q,
            'warehouses' => $warehouses,
            'warehouse' => $warehouse,
        ]);
    }
}

