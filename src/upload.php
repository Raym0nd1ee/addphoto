<?php
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

$conn = new mysqli("localhost", "root", "", "mydb");

if (isset($_FILES['image'])) {
    $targetDir = "../src/";
    $filename = basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . $filename;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        $conn->query("INSERT INTO images (filename) VALUES ('$filename')");
        echo json_encode(["status" => "success", "file" => $filename]);
    } else {
        echo json_encode(["status" => "error", "message" => "Upload failed"]);
    }
}
