<?php
header('Content-Type: application/json');
require '../config/config.php';
require '../config/guard.php';
requireRole(['admin']);

function clean($conn, $key) {
    return $conn->real_escape_string(trim($_POST[$key] ?? ''));
}

// Password-ka marnaba bogga looma soo diro
function readAll($conn) {
    $result = $conn->query("SELECT id, fullname, email, role FROM users ORDER BY id DESC");
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    return ['status' => true, 'message' => 'OK', 'data' => $users];
}

function readOne($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    $result = $conn->query("SELECT id, fullname, email, role FROM users WHERE id = $id");
    if ($result->num_rows == 0) {
        return ['status' => false, 'message' => 'User lama helin'];
    }
    return ['status' => true, 'message' => 'OK', 'data' => $result->fetch_assoc()];
}

function saveUser($conn, $id) {
    $name     = clean($conn, 'fullname');
    $email    = clean($conn, 'email');
    $role     = clean($conn, 'role');
    $raw      = $_POST['password'] ?? '';
    $password = $conn->real_escape_string($raw);

    if ($name == '' || !filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
        return ['status' => false, 'message' => 'Geli magac iyo email sax ah'];
    }
    if (!in_array($role, ['admin', 'staff', 'passenger'])) {
        return ['status' => false, 'message' => 'Role khaldan'];
    }
    // User cusub password waa qasab; marka la beddelayo waa ikhtiyaar
    if (($id == 0 || $raw != '') && strlen($raw) < 5) {
        return ['status' => false, 'message' => 'Password-ku waa inuu 5 xaraf ka badan yahay ama le\'eg yahay'];
    }
    if ($id == $_SESSION['user_id'] && $role != 'admin') {
        return ['status' => false, 'message' => 'Naftaada kama qaadi kartid admin'];
    }

    $check = $conn->query("SELECT id FROM users WHERE email = '$email' AND id != $id");
    if ($check->num_rows > 0) {
        return ['status' => false, 'message' => 'Email-kan hore ayuu u jiray'];
    }

    if ($id == 0) {
        $sql = "INSERT INTO users (fullname, email, password, role)
                VALUES ('$name', '$email', PASSWORD('$password'), '$role')";
    } else {
        $newPass = $raw != '' ? ", password = PASSWORD('$password')" : '';
        $sql = "UPDATE users SET fullname = '$name', email = '$email', role = '$role' $newPass
                WHERE id = $id";
    }

    if ($conn->query($sql)) {
        return ['status' => true, 'message' => 'Waa la kaydiyay'];
    }
    return ['status' => false, 'message' => 'Lama kaydin'];
}

function createUser($conn) {
    return saveUser($conn, 0);
}

function updateUser($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id == 0) {
        return ['status' => false, 'message' => 'ID ayaa maqan'];
    }
    return saveUser($conn, $id);
}

function deleteUser($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id == $_SESSION['user_id']) {
        return ['status' => false, 'message' => 'Naftaada ma tirtiri kartid'];
    }
    if ($conn->query("DELETE FROM users WHERE id = $id")) {
        return ['status' => true, 'message' => 'Waa la tirtiray'];
    }
    return ['status' => false, 'message' => 'Lama tirtiri karo: tigidho ayuu jaray'];
}

$action  = $_POST['action'] ?? '';
$allowed = ['readAll', 'readOne', 'createUser', 'updateUser', 'deleteUser'];

if (in_array($action, $allowed)) {
    $response = $action($conn);
} else {
    $response = ['status' => false, 'message' => 'Invalid action'];
}

echo json_encode($response);
$conn->close();
