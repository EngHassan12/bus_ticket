<?php
header('Content-Type: application/json');
require '../config/config.php';
require '../config/guard.php';
requireRole(['admin']);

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

// Xogta dropdown-yada
function readOptions($conn) {
    return ['status' => true, 'message' => 'OK', 'data' => [
        'buses'  => fetchRows($conn, "SELECT id, bus_number, bus_name, status FROM buses"),
        'routes' => fetchRows($conn, "SELECT id, origin, destination FROM routes")
    ]];
}

function readAll($conn) {
    $sql = "SELECT s.*, b.bus_name, r.origin, r.destination
            FROM schedules s
            JOIN buses b ON s.bus_id = b.id
            JOIN routes r ON s.route_id = r.id
            ORDER BY s.travel_date, s.departure_time";
    return ['status' => true, 'message' => 'OK', 'data' => fetchRows($conn, $sql)];
}

function readOne($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    $rows = fetchRows($conn, "SELECT * FROM schedules WHERE id = $id");
    if (count($rows) == 0) {
        return ['status' => false, 'message' => 'Safar lama helin'];
    }
    return ['status' => true, 'message' => 'OK', 'data' => $rows[0]];
}

function saveSchedule($conn, $id) {
    $bus_id   = (int) ($_POST['bus_id'] ?? 0);
    $route_id = (int) ($_POST['route_id'] ?? 0);
    $date     = clean($conn, 'travel_date');
    $time     = clean($conn, 'departure_time');
    $fare     = (float) ($_POST['fare'] ?? 0);

    if ($bus_id == 0 || $route_id == 0 || $date == '' || $time == '' || $fare <= 0) {
        return ['status' => false, 'message' => 'Buuxi dhammaan meelaha'];
    }

    $bus = $conn->query("SELECT id FROM buses WHERE id = $bus_id AND status = 'active'");
    if ($bus->num_rows == 0) {
        return ['status' => false, 'message' => 'Baskan ma shaqeynayo'];
    }

    $check = $conn->query("SELECT id FROM schedules WHERE bus_id = $bus_id
             AND travel_date = '$date' AND departure_time = '$time' AND id != $id");
    if ($check->num_rows > 0) {
        return ['status' => false, 'message' => 'Baskan safar kale ayuu leeyahay waqtigaas'];
    }

    if ($id == 0) {
        $sql = "INSERT INTO schedules (bus_id, route_id, travel_date, departure_time, fare)
                VALUES ($bus_id, $route_id, '$date', '$time', $fare)";
    } else {
        $sql = "UPDATE schedules SET bus_id = $bus_id, route_id = $route_id,
                travel_date = '$date', departure_time = '$time', fare = $fare WHERE id = $id";
    }

    if ($conn->query($sql)) {
        return ['status' => true, 'message' => 'Waa la kaydiyay'];
    }
    return ['status' => false, 'message' => 'Lama kaydin'];
}

function createSchedule($conn) {
    return saveSchedule($conn, 0);
}

function updateSchedule($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id == 0) {
        return ['status' => false, 'message' => 'ID ayaa maqan'];
    }
    return saveSchedule($conn, $id);
}

function deleteSchedule($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    if ($conn->query("DELETE FROM schedules WHERE id = $id")) {
        return ['status' => true, 'message' => 'Waa la tirtiray'];
    }
    return ['status' => false, 'message' => 'Lama tirtiri karo: tigidho ayaa la jaray'];
}

$action  = $_POST['action'] ?? '';
$allowed = ['readOptions', 'readAll', 'readOne', 'createSchedule', 'updateSchedule', 'deleteSchedule'];

if (in_array($action, $allowed)) {
    $response = $action($conn);
} else {
    $response = ['status' => false, 'message' => 'Invalid action'];
}

echo json_encode($response);
$conn->close();
