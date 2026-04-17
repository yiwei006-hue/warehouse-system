<?php

declare(strict_types=1);

final class LocationsController
{
    public function indexAction(): void
    {
        Auth::requireAnyRole(['admin']);

        $q = trim((string)($_GET['q'] ?? ''));
        $type = trim((string)($_GET['type'] ?? ''));

        $sql = '
            SELECT l.id, w.code AS warehouse_code, l.code, l.name, l.type, l.is_active
            FROM locations l
            JOIN warehouses w ON w.id = l.warehouse_id
        ';
        $where = [];
        $params = [];
        if ($q !== '') {
            $where[] = '(l.code LIKE ? OR l.name LIKE ? OR w.code LIKE ?)';
            $like = '%' . $q . '%';
            $params[] = $like; $params[] = $like; $params[] = $like;
        }
        if ($type !== '') {
            $where[] = 'l.type = ?';
            $params[] = $type;
        }
        if (count($where) > 0) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY w.code, l.code LIMIT 300';

        $locations = DB::select($sql, $params);

        View::render('locations/index', [
            'title' => 'Locations',
            'locations' => $locations,
            'q' => $q,
            'type' => $type,
        ]);
    }

    public function createAction(): void
    {
        Auth::requireAnyRole(['admin']);

        $warehouses = DB::select('SELECT id, code, name FROM warehouses WHERE is_active=1 ORDER BY code');

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $warehouseId = (int)($_POST['warehouse_id'] ?? 0);
            $code = trim((string)($_POST['code'] ?? ''));
            $name = trim((string)($_POST['name'] ?? ''));
            $type = (string)($_POST['type'] ?? 'STORAGE');

            if ($warehouseId <= 0 || $code === '') {
                $error = 'Warehouse and code are required.';
            } else {
                try {
                    DB::execute('
                        INSERT INTO locations (warehouse_id, code, name, type, is_active)
                        VALUES (?, ?, ?, ?, 1)
                    ', [$warehouseId, $code, ($name === '' ? null : $name), $type]);
                    flash_set('success', 'Location created.');
                    redirect(url('index.php?r=locations/index'));
                } catch (Throwable $e) {
                    $error = 'Failed to create location. Code must be unique per warehouse.';
                }
            }
        }

        View::render('locations/form', [
            'title' => 'Create Location',
            'mode' => 'create',
            'error' => $error,
            'warehouses' => $warehouses,
            'location' => ['warehouse_id' => ($warehouses[0]['id'] ?? 0), 'code' => '', 'name' => '', 'type' => 'STORAGE', 'is_active' => 1],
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

        $warehouses = DB::select('SELECT id, code, name FROM warehouses WHERE is_active=1 ORDER BY code');

        $location = DB::one('SELECT id, warehouse_id, code, name, type, is_active FROM locations WHERE id = ?', [$id]);
        if (!$location) {
            http_response_code(404);
            echo "Not found";
            exit;
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $warehouseId = (int)($_POST['warehouse_id'] ?? 0);
            $code = trim((string)($_POST['code'] ?? ''));
            $name = trim((string)($_POST['name'] ?? ''));
            $type = (string)($_POST['type'] ?? 'STORAGE');
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            if ($warehouseId <= 0 || $code === '') {
                $error = 'Warehouse and code are required.';
            } else {
                try {
                    DB::execute('
                        UPDATE locations
                        SET warehouse_id=?, code=?, name=?, type=?, is_active=?
                        WHERE id=?
                    ', [$warehouseId, $code, ($name === '' ? null : $name), $type, $isActive, $id]);
                    flash_set('success', 'Location updated.');
                    redirect(url('index.php?r=locations/index'));
                } catch (Throwable $e) {
                    $error = 'Failed to update location. Code must be unique per warehouse.';
                }
            }
        }

        View::render('locations/form', [
            'title' => 'Edit Location',
            'mode' => 'edit',
            'error' => $error,
            'warehouses' => $warehouses,
            'location' => $location,
        ]);
    }
}

