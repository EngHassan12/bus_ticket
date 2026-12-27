<?php
mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli("localhost", "root", "", "bus_ticket_db");

if ($conn->connect_error) {
    die(json_encode(["status" => false, "message" => "Connection failed"]));
}
