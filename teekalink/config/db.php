<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "vaccination_db";
$port = 3306;

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Connection fail: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

function get_count($conn, $sql) {
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_row($result);
    return $row[0];
}