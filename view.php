<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";

$stmt = $pdo->query("SELECT * FROM recipes ORDER BY id DESC");
$recipes = $stmt->fetchAll();

require_once "../includes/header.php";
?>

<h2>All Recipes</h2>

<?php foreach ($recipes as $recipe): ?>
<div class="recipe-vertical">

    <?php if ($recipe["image"]): ?>
        <img src="../uploads/<?php echo htmlspecialchars($recipe["image"]); ?>">
    <?php endif; ?>

    <h3><?php echo htmlspecialchars($recipe["title"]); ?></h3>

    <p><strong>Cuisine:</strong> <?php echo htmlspecialchars($recipe["cuisine"]); ?></p>
    <p><strong>Difficulty:</strong> <?php echo htmlspecialchars($recipe["difficulty"]); ?></p>

    <p><strong>Instructions:</strong></p>
    <p><?php echo nl2br(htmlspecialchars($recipe["instructions"])); ?></p>

    <a class="btn" href="edit.php?id=<?php echo $recipe["id"]; ?>">Edit</a>
    <a class="btn danger" href="delete.php?id=<?php echo $recipe["id"]; ?>">Delete</a>

</div>
<hr>
<?php endforeach; ?>

<?php require_once "../includes/footer.php"; ?>
