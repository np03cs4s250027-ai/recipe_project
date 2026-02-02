<?php
require_once "../config/db.php";

if (isset($_GET["term"])) {

    $term = $_GET["term"];

    $stmt = $pdo->prepare("SELECT name FROM ingredients WHERE name LIKE ? LIMIT 5");
    $stmt->execute(["%" . $term . "%"]);
    $results = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo json_encode($results);
}
