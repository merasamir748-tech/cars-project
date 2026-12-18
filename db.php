<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "carrentalsystem";
$port = 3307;

$conn = mysqli_connect($host,
    $username,$password,
    $database,$port
);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!mysqli_set_charset($conn, "utf8mb4")) {
    die("Charset error: " . mysqli_error($conn));
}