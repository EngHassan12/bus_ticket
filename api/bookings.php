<?php
header('Content-Type: application/json');
require '../config/config.php';
require '../config/guard.php';
requireRole(['admin', 'staff']);

function clean($conn, $key) {
    return $conn->real_escape_string(trim($_POST[$key] ?? ''));
}

function fetchRows($conn, $sql) {
    $result = $conn->query($sql);
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Safarrada maanta iyo kuwa soo socda
function readSchedules($conn) {
    $sql = "SELECT s.id, s.travel_date, s.departure_time, s.fare,
                   b.bus_name, r.origin, r.destination
            FROM schedules s
            JOIN buses b ON s.bus_id = b.id
            JOIN routes r ON s.route_id = r.id
            WHERE s.travel_date >= CURDATE()
            ORDER BY s.travel_date, s.departure_time";
    return ['status' => true, 'message' => 'OK', 'data' => fetchRows($conn, $sql)];
}

// Tirada kuraasta iyo kuwa la qabsaday
function readSeats($conn) {
    $id = (int) ($_POST['schedule_id'] ?? 0);
    $bus = fetchRows($conn, "SELECT b.capacity FROM schedules s
                             JOIN buses b ON s.bus_id = b.id WHERE s.id = $id");
    if (count($bus) == 0) {
        return ['status' => false, 'message' => 'Safar lama helin'];
    }
    $taken = fetchRows($conn, "SELECT seat_number FROM bookings
                               WHERE schedule_id = $id AND status = 'confirmed'");
    return ['status' => true, 'message' => 'OK', 'data' => [
        'capacity' => (int) $bus[0]['capacity'],
        'taken'    => array_map('intval', array_column($taken, 'seat_number'))
    ]];
}

function createBooking($conn) {
    $schedule_id = (int) ($_POST['schedule_id'] ?? 0);
    $seat        = (int) ($_POST['seat_number'] ?? 0);
    $name        = clean($conn, 'passenger_name');
    $phone       = clean($conn, 'phone');

    if ($schedule_id == 0 || $seat <= 0 || $name == '' || $phone == '') {
        return ['status' => false, 'message' => 'Buuxi meelaha oo dooro kursi'];
    }

    // Transaction: laba qof isku mar isku kursi ma qaadan karaan
    $conn->begin_transaction();

    $bus = fetchRows($conn, "SELECT b.capacity FROM schedules s
                             JOIN buses b ON s.bus_id = b.id
                             WHERE s.id = $schedule_id AND s.travel_date >= CURDATE()
                             FOR UPDATE");
    if (count($bus) == 0 || $seat > $bus[0]['capacity']) {
        $conn->rollback();
        return ['status' => false, 'message' => 'Safar ama kursi khaldan'];
    }

    $check = $conn->query("SELECT id FROM bookings WHERE schedule_id = $schedule_id
             AND seat_number = $seat AND status = 'confirmed'");
    if ($check->num_rows > 0) {
        $conn->rollback();
        return ['status' => false, 'message' => 'Kursigan hore ayaa loo qabsaday'];
    }

    $user_id = (int) $_SESSION['user_id'];   // qofka soo galay

    $sql = "INSERT INTO bookings (schedule_id, user_id, passenger_name, phone, seat_number)
            VALUES ($schedule_id, $user_id, '$name', '$phone', $seat)";
    if (!$conn->query($sql)) {
        $conn->rollback();
        return ['status' => false, 'message' => 'Lama jarin'];
    }
    $ticket = $conn->insert_id;
    $conn->commit();
    return ['status' => true, 'message' => "Tigidhka #$ticket waa la jaray"];
}

function readAll($conn) {
    $sql = "SELECT k.*, s.travel_date, r.origin, r.destination
            FROM bookings k
            JOIN schedules s ON k.schedule_id = s.id
            JOIN routes r ON s.route_id = r.id
            ORDER BY k.id DESC";
    return ['status' => true, 'message' => 'OK', 'data' => fetchRows($conn, $sql)];
}

function payBooking($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    $conn->query("UPDATE bookings SET payment_status = 'paid'
                  WHERE id = $id AND status = 'confirmed'");
    return ['status' => $conn->affected_rows > 0, 'message' => 'Lacag bixinta waa la cusbooneysiiyay'];
}

function cancelBooking($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    $conn->query("UPDATE bookings SET status = 'cancelled' WHERE id = $id");
    return ['status' => $conn->affected_rows > 0, 'message' => 'Tigidhka waa la joojiyay'];
}

$action  = $_POST['action'] ?? '';
$allowed = ['readSchedules', 'readSeats', 'createBooking', 'readAll', 'payBooking', 'cancelBooking'];

if (in_array($action, $allowed)) {
    $response = $action($conn);
} else {
    $response = ['status' => false, 'message' => 'Invalid action'];
}

echo json_encode($response);
$conn->close();
