<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'zat_db');

function getConnection()
{
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");

    return $conn;
}

function closeConnection($conn)
{
    if ($conn) {
        $conn->close();
    }
}

function executeQuery($conn, $sql, $params = [], $types = "")
{
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        return false;
    }

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $result = $stmt->execute();

    return $stmt;
}
