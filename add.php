<?php
session_start();
require_once("../config/db.php");

if (!isset($_SESSION["user"]) || $_SESSION["role"] !== "admin") {
    header("Location: index.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST["title"];
    $cuisine = $_POST["cuisine"];
    $difficulty = $_POST["difficulty"];
    $instructions = $_POST["instructions"];

    // Image Upload
    $imageName = "";
    if (!empty($_FILES["image"]["name"])) {
        $imageName = time() . "_" . $_FILES["image"]["name"];
        move_uploaded_file($_FILES["image"]["tmp_name"], "../uploads/" . $imageName);
    }

    $stmt = $pdo->prepare("INSERT INTO recipes (title, cuisine, difficulty, instructions, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $cuisine, $difficulty, $instructions, $imageName]);

    $message = "Recipe added successfully!";
}

include("../includes/header.php");
?>

<h2>Add Recipe</h2>

<?php if ($message): ?>
    <p class="success"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    <label>Title</label>
    <input type="text" name="title" required>

    <label>Cuisine</label>
    <input type="text" name="cuisine" required>

    <label>Difficulty</label>
    <select name="difficulty" required>
        <option value="Easy">Easy</option>
        <option value="Medium">Medium</option>
        <option value="Hard">Hard</option>
    </select>

    <label>Instructions</label>
    <textarea name="instructions" required></textarea>

    <label>Image</label>
    <input type="file" name="image" accept="image/*">

    <button type="submit" class="btn-primary">Add Recipe</button>
</form>

<?php include("../includes/footer.php"); ?>
