<?php

header('Content-Type: application/json');

$host = "mysql";
$user = "appuser";
$password = "apppass";
$database = "appdb";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode([
        "status" => "error",
        "message" => $conn->connect_error
    ]));
}

$name = $_POST['Name'] ?? '';
$age = $_POST['Age'] ?? '';

if (empty($name) || empty($age)) {
    http_response_code(400);
    die(json_encode([
        "status" => "error",
        "message" => "Name and Age are required"
    ]));
}

$stmt = $conn->prepare(
    "INSERT INTO Table1 (Name, Age) VALUES (?, ?)"
);

$stmt->bind_param("si", $name, $age);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Row inserted"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>
