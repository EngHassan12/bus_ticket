<?php
session_start();

// Kaliya doorarka la oggol yahay ayaa sii gudbaya
function requireRole($roles) {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        die(json_encode(['status' => false, 'message' => 'Fadlan soo gal']));
    }
    // Role-ka database-ka ka akhri, si isbeddelku isla markiiba u dhaqan galo
    global $conn;
    $id   = (int) $_SESSION['user_id'];
    $user = $conn->query("SELECT role FROM users WHERE id = $id")->fetch_assoc();
    if (!$user || !in_array($user['role'], $roles)) {
        http_response_code(403);
        die(json_encode(['status' => false, 'message' => 'Ogolaansho ma lihid']));
    }
}
