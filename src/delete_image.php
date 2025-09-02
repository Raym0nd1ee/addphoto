<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

$conn = new mysqli("localhost", "root", "", "mydb");

$data = json_decode(file_get_contents("php://input"), true);
$id = intval($data['id']);

// Get filename from DB
$result = $conn->query("SELECT filename FROM images WHERE id=$id");
if ($row = $result->fetch_assoc()) {
    $filePath = "../src/" . $row['filename'];

    // Delete file from folder if it exists
    if (file_exists($filePath)) {
        unlink($filePath);
    }

    // Delete record from DB
    $conn->query("DELETE FROM images WHERE id=$id");

    echo json_encode(["status" => "success", "message" => "Image deleted"]);
} else {
    echo json_encode(["status" => "error", "message" => "Image not found"]);
}
