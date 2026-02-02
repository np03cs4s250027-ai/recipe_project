<?php
session_start();
require_once("../config/db.php");

if (!isset($_SESSION["user"]) || $_SESSION["role"] !== "admin") {
    header("Location: index.php");
    exit();
}

$id = $_GET["id"];

$stmt = $pdo->prepare("DELETE FROM recipes WHERE id = ?");
$stmt->execute([$id]);

header("Location: view.php");
exit();
