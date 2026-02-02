<?php
if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

/* SAFE ROLE CHECK */
$role = $_SESSION["role"] ?? "user";
?>


<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="navbar">
    <span>Welcome, <?php echo $_SESSION["user"]; ?></span>

    <a href="index.php">Home</a>
    <a href="view.php">View Recipes</a>

    <?php if ($role === "admin"): ?>

        <a href="add.php">Add Recipe</a>
        <a href="admin_queries.php">User Queries</a>
    <?php endif; ?>

    <a href="contact.php">Contact Us</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">

