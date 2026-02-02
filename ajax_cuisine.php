<?php
require_once "../config/db.php";

$term = $_GET["term"] ?? "";

$stmt = $pdo->prepare("SELECT DISTINCT cuisine FROM recipes WHERE cuisine LIKE ? LIMIT 5");
$stmt->execute(["%$term%"]);

echo json_encode($stmt->fetchAll(PDO::FETCH_COLUMN));
