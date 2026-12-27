<?php
header('Content-Type: application/json');
require '../config/config.php';
require '../config/guard.php';
requireRole(['admin']);

function clean($conn, $key) {
    return $conn->real_escape_string(trim($_POST[$key] ?? ''));
}

// Soo akhri xogta foomka oo hubi (create iyo update labadaba)
function saveRoute($conn, $id) {
    $origin      = clean($conn, 'origin');
    $destination = clean($conn, 'destination');
    $distance    = (float) ($_POST['distance_km'] ?? 0);

    if ($origin == '' || $destination == '' || $distance <= 0) {
        return ['status' => false, 'message' => 'Buuxi dhammaan meelaha'];
    }
    if (strtolower($origin) == strtolower($destination)) {
        return ['status' => false, 'message' => 'Labada magaalo isku mid ma noqon karaan'];
    }

    $check = $conn->query("SELECT id FROM routes
             WHERE origin = '$origin' AND destination = '$destination' AND id != $id");
    if ($check->num_rows > 0) {
        return ['status' => false, 'message' => 'Waddadan hore ayey u jirtay'];
    }

    if ($id == 0) {
        $sql = "INSERT INTO routes (origin, destination, distance_km)
                VALUES ('$origin', '$destination', $distance)";
    } else {
        $sql = "UPDATE routes SET origin = '$origin', destination = '$destination',
                distance_km = $distance WHERE id = $id";
    }

    if ($conn->query($sql)) {
        return ['status' => true, 'message' => 'Waa la kaydiyay'];
    }
    return ['status' => false, 'message' => 'Lama kaydin'];
}

function createRoute($conn) {
    return saveRoute($conn, 0);
}

function updateRoute($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id == 0) {
        return ['status' => false, 'message' => 'ID ayaa maqan'];
    }
    return saveRoute($conn, $id);
}

function readAll($conn) {
    $result = $conn->query("SELECT * FROM routes ORDER BY id DESC");
    $routes = [];
    while ($row = $result->fetch_assoc()) {
        $routes[] = $row;
    }
    return ['status' => true, 'message' => 'OK', 'data' => $routes];
}

function readOne($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    $result = $conn->query("SELECT * FROM routes WHERE id = $id");
    if ($result->num_rows == 0) {
        return ['status' => false, 'message' => 'Waddo lama helin'];
    }
    return ['status' => true, 'message' => 'OK', 'data' => $result->fetch_assoc()];
}

function deleteRoute($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    if ($conn->query("DELETE FROM routes WHERE id = $id")) {
        return ['status' => true, 'message' => 'Waa la tirtiray'];
    }
    return ['status' => false, 'message' => 'Lama tirtiri karo: waddadan safar ayaa ku qoran'];
}

$action  = $_POST['action'] ?? '';
$allowed = ['createRoute', 'readAll', 'readOne', 'updateRoute', 'deleteRoute'];

if (in_array($action, $allowed)) {
    $response = $action($conn);
} else {
    $response = ['status' => false, 'message' => 'Invalid action'];
}

echo json_encode($response);
$conn->close();
