<?php
header('Content-Type: application/json');
session_start();
require '../config/config.php';

function login($conn) {
    $email    = $conn->real_escape_string(trim($_POST['email'] ?? ''));
    $password = $conn->real_escape_string($_POST['password'] ?? '');

    $result = $conn->query("SELECT id, fullname, role FROM users
                            WHERE email = '$email' AND password = PASSWORD('$password')");
    if ($result->num_rows == 0) {
        return ['status' => false, 'message' => 'Email ama password khaldan'];
    }
    $user = $result->fetch_assoc();
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role']    = $user['role'];
    return ['status' => true, 'message' => 'Soo dhawoow ' . $user['fullname'], 'data' => $user];
}

// Rakaabka cusub: role-ku had iyo jeer waa passenger
function register($conn) {
    $name     = $conn->real_escape_string(trim($_POST['fullname'] ?? ''));
    $email    = $conn->real_escape_string(trim($_POST['email'] ?? ''));
    $raw      = $_POST['password'] ?? '';
    $password = $conn->real_escape_string($raw);

    if ($name == '' || !filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL) || strlen($raw) < 5) {
        return ['status' => false, 'message' => 'Geli magac, email sax ah iyo password 5 xaraf ama ka badan'];
    }
    $sql = "INSERT INTO users (fullname, email, password, role)
            VALUES ('$name', '$email', PASSWORD('$password'), 'passenger')";
    if ($conn->query($sql)) {
        return ['status' => true, 'message' => 'Waad is diiwaangelisay, hadda soo gal'];
    }
    return ['status' => false, 'message' => 'Email-kan hore ayuu u jiray'];
}

function logout($conn) {
    session_destroy();
    return ['status' => true, 'message' => 'Waad ka baxday'];
}

$action  = $_POST['action'] ?? '';
$allowed = ['login', 'register', 'logout'];

if (in_array($action, $allowed)) {
    $response = $action($conn);
} else {
    $response = ['status' => false, 'message' => 'Invalid action'];
}

echo json_encode($response);
$conn->close();
