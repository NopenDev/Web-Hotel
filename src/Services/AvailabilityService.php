<?php
declare(strict_types=1);

class AvailabilityService
{
    public static function expireStalePending(PDO $pdo): int
    {
        $stmt = $pdo->prepare(
            "UPDATE reservations
             SET status = 'expired'
             WHERE status = 'pending'
               AND expires_at IS NOT NULL
               AND expires_at < NOW()"
        );
        $stmt->execute();
        return $stmt->rowCount();
    }

    public static function validateDatesAndGuests(string $checkIn, string $checkOut, int $guests): array
    {
        $errors = [];
        $today = (new DateTimeImmutable('today'))->format('Y-m-d');

        $ci = DateTimeImmutable::createFromFormat('!Y-m-d', $checkIn);
        $co = DateTimeImmutable::createFromFormat('!Y-m-d', $checkOut);

        if (!$ci || $ci->format('Y-m-d') !== $checkIn) {
            $errors[] = 'Format tanggal check-in tidak valid.';
        }
        if (!$co || $co->format('Y-m-d') !== $checkOut) {
            $errors[] = 'Format tanggal check-out tidak valid.';
        }

        if (empty($errors)) {
            if ($checkIn < $today) {
                $errors[] = 'Tanggal check-in tidak boleh di masa lalu.';
            }
            if ($checkOut <= $checkIn) {
                $errors[] = 'Tanggal check-out harus sesudah tanggal check-in.';
            }
        }

        if ($guests < 1 || $guests > 20) {
            $errors[] = 'Jumlah tamu harus minimal 1 orang.';
        }

        $nights = 0;
        if (empty($errors) && $ci && $co) {
            $nights = (int)$ci->diff($co)->days;
            if ($nights < 1) {
                $errors[] = 'Minimal menginap adalah 1 malam.';
            }
        }

        return [
            'valid'  => empty($errors),
            'errors' => $errors,
            'nights' => $nights,
        ];
    }

    public static function countAvailableUnits(PDO $pdo, int $roomTypeId, string $checkIn, string $checkOut): int
    {
        self::expireStalePending($pdo);

        $sql = "SELECT COUNT(rm.id) AS avail_count
                FROM rooms rm
                WHERE rm.room_type_id = :rtid
                  AND rm.status = 'active'
                  AND rm.operational_status NOT IN ('maintenance', 'cleaning')
                  AND NOT EXISTS (
                      SELECT 1
                      FROM reservations res
                      WHERE res.room_id = rm.id
                        AND res.check_in < :check_out
                        AND res.check_out > :check_in
                        AND (
                            res.status IN ('confirmed', 'checked_in')
                            OR (res.status = 'pending' AND (res.expires_at IS NULL OR res.expires_at >= NOW()))
                        )
                  )";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':rtid'      => $roomTypeId,
            ':check_in'  => $checkIn,
            ':check_out' => $checkOut,
        ]);
        return (int)$stmt->fetchColumn();
    }

    public static function searchRoomTypes(
        PDO $pdo,
        ?string $checkIn = null,
        ?string $checkOut = null,
        int $guests = 1,
        ?float $maxPrice = null,
        ?string $keyword = null,
        bool $onlyAvailable = false
    ): array {
        self::expireStalePending($pdo);

        $params = [':guests' => max(1, $guests)];
        $where = ["rt.status = 'active'", "rt.max_guests >= :guests"];

        if ($maxPrice !== null && $maxPrice > 0) {
            $where[] = 'rt.base_price <= :max_price';
            $params[':max_price'] = $maxPrice;
        }
        if ($keyword !== null && trim($keyword) !== '') {
            $where[] = '(rt.name LIKE :kw OR rt.description LIKE :kw2)';
            $kw = '%' . trim($keyword) . '%';
            $params[':kw'] = $kw;
            $params[':kw2'] = $kw;
        }

        $hasDates = ($checkIn !== null && $checkOut !== null && $checkIn !== '' && $checkOut !== '');
        if ($hasDates) {
            $availSubquery = "(SELECT COUNT(rm.id)
                               FROM rooms rm
                               WHERE rm.room_type_id = rt.id
                                 AND rm.status = 'active'
                                 AND rm.operational_status NOT IN ('maintenance', 'cleaning')
                                 AND NOT EXISTS (
                                     SELECT 1 FROM reservations res
                                     WHERE res.room_id = rm.id
                                       AND res.check_in < :check_out
                                       AND res.check_out > :check_in
                                       AND (
                                           res.status IN ('confirmed', 'checked_in')
                                           OR (res.status = 'pending' AND (res.expires_at IS NULL OR res.expires_at >= NOW()))
                                       )
                                 ))";
            $params[':check_in'] = $checkIn;
            $params[':check_out'] = $checkOut;
        } else {
            $availSubquery = "(SELECT COUNT(rm.id) FROM rooms rm WHERE rm.room_type_id = rt.id AND rm.status = 'active' AND rm.operational_status NOT IN ('maintenance', 'cleaning'))";
        }

        $sql = "SELECT rt.*,
                       {$availSubquery} AS available_units,
                       (SELECT COUNT(rm2.id) FROM rooms rm2 WHERE rm2.room_type_id = rt.id AND rm2.status = 'active') AS total_active_units,
                       (SELECT ri.image_path FROM room_images ri WHERE ri.room_type_id = rt.id ORDER BY ri.is_primary DESC, ri.sort_order ASC, ri.id ASC LIMIT 1) AS primary_image
                FROM room_types rt
                WHERE " . implode(' AND ', $where) . "
                ORDER BY rt.base_price ASC, rt.id ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        // Attach amenities
        $amStmt = $pdo->query(
            'SELECT rta.room_type_id, a.id, a.name, a.icon_key
             FROM room_type_amenities rta
             JOIN amenities a ON a.id = rta.amenity_id
             ORDER BY a.name ASC'
        );
        $amMap = [];
        foreach ($amStmt->fetchAll() as $am) {
            $amMap[(int)$am['room_type_id']][] = $am;
        }

        $result = [];
        foreach ($rows as $row) {
            $row['available_units'] = (int)$row['available_units'];
            $row['amenities'] = $amMap[(int)$row['id']] ?? [];
            if ($onlyAvailable && $row['available_units'] <= 0) {
                continue;
            }
            $result[] = $row;
        }

        return $result;
    }
}
