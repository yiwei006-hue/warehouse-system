<?php

declare(strict_types=1);

final class ScanLogger
{
    public static function log(
        int $userId,
        string $eventType,
        string $barcode,
        ?int $productId = null,
        ?int $locationId = null,
        ?int $txId = null,
        ?array $meta = null
    ): void {
        $metaJson = $meta ? json_encode($meta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;
        DB::execute('
            INSERT INTO scan_logs (user_id, event_type, barcode, product_id, location_id, tx_id, meta_json)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ', [
            $userId,
            $eventType,
            $barcode,
            $productId,
            $locationId,
            $txId,
            $metaJson,
        ]);
    }
}

