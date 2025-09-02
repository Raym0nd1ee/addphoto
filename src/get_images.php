<?php
header("Access-Control-Allow-Origin: *");
$conn = new mysqli("localhost", "root", "", "mydb");

$result = $conn->query("SELECT * FROM images");
$images = [];

while ($row = $result->fetch_assoc()) {
    $images[] = [
        "id" => $row["id"],
        "url" => "http://localhost/list-with-products/src/" . $row["filename"]
    ];
}

echo json_encode($images);
