<?php

declare(strict_types=1);

final class ScanlogsController
{
    public function indexAction(): void
    {
        Auth::requireAnyRole(['admin', 'staff', 'shipper']);

        $q = trim((string)($_GET['q'] ?? ''));

        $sql = '
            SELECT sl.id, sl.created_at, sl.event_type, sl.barcode,
                   u.full_name, u.email,
                   p.sku, p.name AS product_name,
                   l.code AS location_code,
                   sl.tx_id
            FROM scan_logs sl
            JOIN users u ON u.id = sl.user_id
            LEFT JOIN products p ON p.id = sl.product_id
            LEFT JOIN locations l ON l.id = sl.location_id
        ';
        $where = [];
        $params = [];
        if ($q !== '') {
            $where[] = '(sl.barcode LIKE ? OR u.email LIKE ? OR p.sku LIKE ? OR l.code LIKE ?)';
            $like = '%' . $q . '%';
            $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
        }
        if (count($where) > 0) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY sl.created_at DESC LIMIT 300';

        $rows = DB::select($sql, $params);

        View::render('scanlogs/index', [
            'title' => 'Scan Logs',
            'rows' => $rows,
            'q' => $q,
        ]);
    }
}

