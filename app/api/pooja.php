<?php
header("Content-Type: application/json");

include "db.php";

// Check connection
if ($conn->connect_error) {
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

$result = $conn->query("SELECT * FROM pooja ORDER BY id DESC");

$poojas = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $poojas[] = $row;
    }
}

echo json_encode($poojas);
