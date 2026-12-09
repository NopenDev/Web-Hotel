<?php
declare(strict_types=1);

class ReportService
{
    public static function getAdminDashboardStats(PDO $pdo): array
    {
        AvailabilityService::expireStalePending($pdo);

        $totalRooms = (int)$pdo->query('SELECT COUNT(*) FROM rooms')->fetchColumn();
        $activeRooms = (int)$pdo->query("SELECT COUNT(*) FROM rooms WHERE status = 'active'")->fetchColumn();
        $totalRoomTypes = (int)$pdo->query("SELECT COUNT(*) FROM room_types WHERE status = 'active'")->fetchColumn();
        $totalCustomers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
        $pendingReservations = (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'pending'")->fetchColumn();
        $checkedInNow = (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'checked_in'")->fetchColumn();
        $pendingPayments = (int)$pdo->query("SELECT COUNT(*) FROM payments WHERE payment_status = 'pending_verification'")->fetchColumn();
        $totalPaidRevenue = (float)$pdo->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payment_status = 'paid'")->fetchColumn();
        $totalReservations = (int)$pdo->query('SELECT COUNT(*) FROM reservations')->fetchColumn();

        $statusCounts = [];
        $stStmt = $pdo->query('SELECT status, COUNT(*) AS cnt FROM reservations GROUP BY status');
        foreach ($stStmt->fetchAll() as $row) {
            $statusCounts[$row['status']] = (int)$row['cnt'];
        }

        $monthlyStmt = $pdo->query(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') AS ym,
                    COUNT(*) AS total_bookings
             FROM reservations
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
             GROUP BY ym
             ORDER BY ym ASC"
        );
        $monthlyTrend = $monthlyStmt->fetchAll();

        $recentStmt = $pdo->query(
            "SELECT r.*, u.full_name AS customer_name, rm.room_number, rt.name AS room_type_name,
                    (SELECT p.payment_status FROM payments p WHERE p.reservation_id = r.id ORDER BY p.id DESC LIMIT 1) AS latest_payment_status
             FROM reservations r
             JOIN users u ON u.id = r.user_id
             JOIN rooms rm ON rm.id = r.room_id
             JOIN room_types rt ON rt.id = rm.room_type_id
             ORDER BY r.created_at DESC
             LIMIT 8"
        );

        return [
            'total_rooms'          => $totalRooms,
            'active_rooms'         => $activeRooms,
            'total_room_types'     => $totalRoomTypes,
            'total_customers'      => $totalCustomers,
            'pending_reservations' => $pendingReservations,
            'checked_in_now'       => $checkedInNow,
            'pending_payments'     => $pendingPayments,
            'total_paid_revenue'   => $totalPaidRevenue,
            'total_reservations'   => $totalReservations,
            'status_counts'        => $statusCounts,
            'monthly_trend'        => $monthlyTrend,
            'recent_reservations'  => $recentStmt->fetchAll(),
        ];
    }

    public static function getFilteredReport(
        PDO $pdo,
        ?string $dateFrom = null,
        ?string $dateTo = null,
        ?string $status = null,
        ?int $roomTypeId = null
    ): array {
        AvailabilityService::expireStalePending($pdo);

        $where = ['1=1'];
        $params = [];

        if ($dateFrom !== null && $dateFrom !== '') {
            $where[] = 'r.check_in >= :date_from';
            $params[':date_from'] = $dateFrom;
        }
        if ($dateTo !== null && $dateTo !== '') {
            $where[] = 'r.check_in <= :date_to';
            $params[':date_to'] = $dateTo;
        }
        if ($status !== null && $status !== '') {
            $where[] = 'r.status = :status';
            $params[':status'] = $status;
        }
        if ($roomTypeId !== null && $roomTypeId > 0) {
            $where[] = 'rm.room_type_id = :rtid';
            $params[':rtid'] = $roomTypeId;
        }

        $sql = "SELECT r.*,
                       u.full_name AS customer_name,
                       u.email AS customer_email,
                       rm.room_number,
                       rt.name AS room_type_name,
                       COALESCE((SELECT SUM(p.amount) FROM payments p WHERE p.reservation_id = r.id AND p.payment_status = 'paid'), 0) AS paid_amount,
                       (SELECT p2.payment_status FROM payments p2 WHERE p2.reservation_id = r.id ORDER BY p2.id DESC LIMIT 1) AS latest_payment_status
                FROM reservations r
                JOIN users u ON u.id = r.user_id
                JOIN rooms rm ON rm.id = r.room_id
                JOIN room_types rt ON rt.id = rm.room_type_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY r.created_at DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $totalBookings = count($rows);
        $totalPaidRevenue = 0.0;
        $confirmedOrActive = 0;
        foreach ($rows as $row) {
            $totalPaidRevenue += (float)$row['paid_amount'];
            if (in_array($row['status'], ['confirmed', 'checked_in', 'checked_out'], true)) {
                $confirmedOrActive++;
            }
        }

        return [
            'rows'    => $rows,
            'summary' => [
                'total_bookings'      => $totalBookings,
                'confirmed_or_active' => $confirmedOrActive,
                'total_paid_revenue'  => $totalPaidRevenue,
            ],
        ];
    }
}
