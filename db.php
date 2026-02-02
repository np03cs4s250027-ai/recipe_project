<?php
$host = 'localhost';
$db   = 'np03cs4s250027';
$user = 'np03cs4s250027';
$pass = '6hC75w9etj';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

