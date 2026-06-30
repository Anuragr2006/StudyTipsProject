<?php
header('Content-Type: application/json');

$name = isset($_GET['name']) ? $_GET['name'] : "Guest";

$response = [
    "message" => "Hello, $name! Welcome to the Study Tips API."
];

echo json_encode($response);
?>