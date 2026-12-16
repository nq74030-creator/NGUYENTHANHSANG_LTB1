<?php
header("Content-Type: text/html; charset=UTF-8");

$server = "localhost\\SQLEXPRESS";
$database = "trantruongminhhoa_mydb1";

$username = null;
$password = null;

$conn = null;

try {
    if (!in_array("sqlsrv", PDO::getAvailableDrivers(), true)) {
        throw new PDOException("Chưa bật driver pdo_sqlsrv trong php.ini.");
    }

    $dsn = "sqlsrv:Server=$server;Database=$database;TrustServerCertificate=true";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Kết nối SQL Server thành công";
} catch (PDOException $e) {
    echo "Kết nối thất bại: " . htmlspecialchars($e->getMessage());
} finally {
    $conn = null;
}