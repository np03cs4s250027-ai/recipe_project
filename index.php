<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";

/* SEARCH QUERY */
$sql = "SELECT DISTINCT r.* FROM recipes r
        LEFT JOIN recipe_ingredients ri ON r.id = ri.recipe_id
        LEFT JOIN ingredients i ON ri.ingredient_id = i.id
        WHERE 1=1";

$params = [];

if (!empty($_GET["title"])) {
    $sql .= " AND r.title LIKE ?";
    $params[] = "%" . $_GET["title"] . "%";
}

if (!empty($_GET["cuisine"])) {
    $sql .= " AND r.cuisine LIKE ?";
    $params[] = "%" . $_GET["cuisine"] . "%";
}

if (!empty($_GET["difficulty"])) {
    $sql .= " AND r.difficulty = ?";
    $params[] = $_GET["difficulty"];
}

if (!empty($_GET["ingredient"])) {
    $sql .= " AND i.name LIKE ?";
    $params[] = "%" . $_GET["ingredient"] . "%";
}

$sql .= " ORDER BY r.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$recipes = $stmt->fetchAll();

require_once "../includes/header.php";
?>

<h2>Search Recipes</h2>

<form method="GET" class="search-form">

<label>Title</label>
<input type="text" id="titleInput" name="title">

<label>Cuisine</label>
<input type="text" id="cuisineInput" name="cuisine">

<label>Difficulty</label>
<select name="difficulty">
    <option value="">Any</option>
    <option value="Easy">Easy</option>
    <option value="Medium">Medium</option>
    <option value="Hard">Hard</option>
</select>

<label>Ingredient</label>
<input type="text" id="ingredientInput" name="ingredient">

<button type="submit">Search</button>
</form>

<hr>

<h2>All Recipes</h2>

<table class="recipe-table">
<tr>
    <th>Title</th>
    <th>Cuisine</th>
    <th>Difficulty</th>
    <th>Image</th>
    <th>Actions</th>
</tr>

<?php foreach ($recipes as $recipe): ?>
<tr>
    <td><?php echo htmlspecialchars($recipe["title"]); ?></td>
    <td><?php echo htmlspecialchars($recipe["cuisine"]); ?></td>
    <td><?php echo htmlspecialchars($recipe["difficulty"]); ?></td>
    <td>
        <?php if ($recipe["image"]): ?>
            <img src="../uploads/<?php echo htmlspecialchars($recipe["image"]); ?>" width="80">
        <?php endif; ?>
    </td>
    <td>
        <a class="btn" href="edit.php?id=<?php echo $recipe["id"]; ?>">Edit</a>
        <a class="btn danger" href="delete.php?id=<?php echo $recipe["id"]; ?>">Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

<?php require_once "../includes/footer.php"; ?>
