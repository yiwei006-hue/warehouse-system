<?php

declare(strict_types=1);

final class DB
{
    private static ?mysqli $conn = null;
    private static bool $inTx = false;

    public static function conn(): mysqli
    {
        if (self::$conn instanceof mysqli) {
            return self::$conn;
        }

        $c = $GLOBALS['WMS_DB'] ?? null;
        if (!$c instanceof mysqli) {
            throw new RuntimeException('Database connection not initialized. Check config/config.php');
        }

        self::$conn = $c;
        return self::$conn;
    }

    public static function begin(): void
    {
        self::conn()->begin_transaction();
        self::$inTx = true;
    }

    public static function commit(): void
    {
        self::conn()->commit();
        self::$inTx = false;
    }

    public static function rollback(): void
    {
        self::conn()->rollback();
        self::$inTx = false;
    }

    public static function inTransaction(): bool
    {
        return self::$inTx;
    }

    public static function select(string $sql, array $params = []): array
    {
        $conn = self::conn();
        if (count($params) === 0) {
            $res = $conn->query($sql);
            return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        }

        $stmt = self::prepareAndExecute($sql, $params);
        $res = $stmt->get_result();
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    public static function one(string $sql, array $params = []): ?array
    {
        $rows = self::select($sql, $params);
        return $rows[0] ?? null;
    }

    public static function execute(string $sql, array $params = []): int
    {
        $conn = self::conn();
        if (count($params) === 0) {
            $conn->query($sql);
            return $conn->affected_rows;
        }

        $stmt = self::prepareAndExecute($sql, $params);
        return $stmt->affected_rows;
    }

    public static function insert(string $sql, array $params = []): int
    {
        self::execute($sql, $params);
        return (int)self::conn()->insert_id;
    }

    private static function prepareAndExecute(string $sql, array $params): mysqli_stmt
    {
        $conn = self::conn();
        $stmt = $conn->prepare($sql);

        if (count($params) > 0) {
            $types = self::inferTypes($params);
            $bind = [];
            $bind[] = $types;
            foreach ($params as $i => $v) {
                $bind[] = &$params[$i];
            }
            call_user_func_array([$stmt, 'bind_param'], $bind);
        }

        $stmt->execute();
        return $stmt;
    }

    private static function inferTypes(array $params): string
    {
        $types = '';
        foreach ($params as $p) {
            if (is_int($p)) $types .= 'i';
            elseif (is_float($p)) $types .= 'd';
            else $types .= 's';
        }
        return $types;
    }
}

