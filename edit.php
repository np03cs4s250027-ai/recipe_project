<?php
session_start();
require_once("../config/db.php");

if (!isset($_SESSION["user"]) || $_SESSION["role"] !== "admin") {
    header("Location: index.php");
    exit();
}

$id = $_GET["id"];

$stmt = $pdo->prepare("SELECT * FROM recipes WHERE id = ?");
$stmt->execute([$id]);
$recipe = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST["title"];
    $cuisine = $_POST["cuisine"];
    $difficulty = $_POST["difficulty"];
    $instructions = $_POST["instructions"];

    $imageName = $recipe["image"];

    if (!empty($_FILES["image"]["name"])) {
        $imageName = time() . "_" . $_FILES["image"]["name"];
        move_uploaded_file($_FILES["image"]["tmp_name"], "../uploads/" . $imageName);
    }

    $update = $pdo->prepare("UPDATE recipes SET title=?, cuisine=?, difficulty=?, instructions=?, image=? WHERE id=?");
    $update->execute([$title, $cuisine, $difficulty, $instructions, $imageName, $id]);

    header("Location: view.php");
    exit();
}

include("../includes/header.php");
?>

<h2>Edit Recipe</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Title</label>
    <input type="text" name="title" value="<?php echo $recipe['title']; ?>" required>

    <label>Cuisine</label>
    <input type="text" name="cuisine" value="<?php echo $recipe['cuisine']; ?>" required>

    <label>Difficulty</label>
    <select name="difficulty">
        <option <?php if($recipe['difficulty']=="Easy") echo "selected"; ?>>Easy</option>
        <option <?php if($recipe['difficulty']=="Medium") echo "selected"; ?>>Medium</option>
        <option <?php if($recipe['difficulty']=="Hard") echo "selected"; ?>>Hard</option>
    </select>

    <label>Instructions</label>
    <textarea name="instructions" required><?php echo $recipe['instructions']; ?></textarea>

    <label>Change Image</label>
    <input type="file" name="image" accept="image/*">

    <button type="submit" class="btn-primary">Update Recipe</button>
</form>

<?php include("../includes/footer.php"); ?>
