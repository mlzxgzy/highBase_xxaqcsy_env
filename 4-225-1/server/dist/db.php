<?php
$host = 'localhost';
$user = 'admin';
$pass = 'password';
$db   = 'infoboard';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("数据库连接失败: " . $conn->connect_error);
}

