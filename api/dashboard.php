<?php
header('Content-Type: application/json');
require '../config/config.php';
require '../config/guard.php';
requireRole(['admin']);

function total($conn, $sql) {
    return $conn->query($sql)->fetch_row()[0];
}

echo json_encode(['status' => true, 'message' => 'OK', 'data' => [
    'buses'     => total($conn, "SELECT COUNT(*) FROM buses"),
    'routes'    => total($conn, "SELECT COUNT(*) FROM routes"),
    'schedules' => total($conn, "SELECT COUNT(*) FROM schedules WHERE travel_date >= CURDATE()"),
    'tickets'   => total($conn, "SELECT COUNT(*) FROM bookings WHERE status = 'confirmed'"),
    'income'    => total($conn, "SELECT COALESCE(SUM(s.fare), 0) FROM bookings k
                                 JOIN schedules s ON k.schedule_id = s.id
                                 WHERE k.status = 'confirmed' AND k.payment_status = 'paid'")
]]);
$conn->close();
