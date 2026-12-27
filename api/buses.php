<?php
header('Content-Type: application/json');
require '../config/config.php';
require '../config/guard.php';
requireRole(['admin']);

function clean($conn, $key) {
    return $conn->real_escape_string(trim($_POST[$key] ?? ''));
}

// Soo akhri xogta foomka oo hubi (create iyo update labadaba)
function saveBus($conn, $id) {
    $number   = clean($conn, 'bus_number');
    $name     = clean($conn, 'bus_name');
    $capacity = (int) ($_POST['capacity'] ?? 0);
    $status   = clean($conn, 'status');

    if ($number == '' || $name == '' || $capacity <= 0) {
        return ['status' => false, 'message' => 'Buuxi dhammaan meelaha'];
    }
    if ($status != 'active' && $status != 'maintenance') {
        return ['status' => false, 'message' => 'Status khaldan'];
    }

    $check = $conn->query("SELECT id FROM buses WHERE bus_number = '$number' AND id != $id");
    if ($check->num_rows > 0) {
        return ['status' => false, 'message' => 'Lambarka baskan hore ayuu u jiray'];
    }

    if ($id == 0) {
        $sql = "INSERT INTO buses (bus_number, bus_name, capacity, status)
                VALUES ('$number', '$name', $capacity, '$status')";
    } else {
        $sql = "UPDATE buses SET bus_number = '$number', bus_name = '$name',
                capacity = $capacity, status = '$status' WHERE id = $id";
    }

    if ($conn->query($sql)) {
        return ['status' => true, 'message' => 'Waa la kaydiyay'];
    }
    return ['status' => false, 'message' => 'Lama kaydin'];
}

function createBus($conn) {
    return saveBus($conn, 0);
}

function updateBus($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id == 0) {
        return ['status' => false, 'message' => 'ID ayaa maqan'];
    }
    return saveBus($conn, $id);
}

function readAll($conn) {
    $result = $conn->query("SELECT * FROM buses ORDER BY id DESC");
    $buses = [];
    while ($row = $result->fetch_assoc()) {
        $buses[] = $row;
    }
    return ['status' => true, 'message' => 'OK', 'data' => $buses];
}

function readOne($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    $result = $conn->query("SELECT * FROM buses WHERE id = $id");
    if ($result->num_rows == 0) {
        return ['status' => false, 'message' => 'Bas lama helin'];
    }
    return ['status' => true, 'message' => 'OK', 'data' => $result->fetch_assoc()];
}

function deleteBus($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    if ($conn->query("DELETE FROM buses WHERE id = $id")) {
        return ['status' => true, 'message' => 'Waa la tirtiray'];
    }
    return ['status' => false, 'message' => 'Lama tirtiri karo: baskan safar ayuu ku jiraa'];
}

$action  = $_POST['action'] ?? '';
$allowed = ['createBus', 'readAll', 'readOne', 'updateBus', 'deleteBus'];

if (in_array($action, $allowed)) {
    $response = $action($conn);
} else {
    $response = ['status' => false, 'message' => 'Invalid action'];
}

echo json_encode($response);
$conn->close();
