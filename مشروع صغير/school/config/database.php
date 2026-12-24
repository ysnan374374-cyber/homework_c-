<?php

$server = "localhost\SQLEXPRESS";
$database = "school_db";

try {

    $conn = new PDO(
        "sqlsrv:Server=$server;Database=$database;TrustServerCertificate=true",
        null,
        null
    );

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    //echo "Database Connected Successfully!";

} catch (PDOException $e) {

    die("Connection Failed: " . $e->getMessage());

}