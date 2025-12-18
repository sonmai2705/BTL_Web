<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "he_thong_thi_truc_tuyen";

    // Create connection
    $conn = new mysqli($servername, $username, $password,$database);

    // Check connection
    if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    }
    echo "Connected successfully";
?>