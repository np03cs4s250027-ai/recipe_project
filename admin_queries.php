<?php
session_start();
require_once("../config/db.php");

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM queries ORDER BY created_at DESC");
$queries = $stmt->fetchAll();

include("../includes/header.php");
?>

<h2>User Queries</h2>

<?php if (count($queries) === 0): ?>
    <p>No queries submitted yet.</p>
<?php else: ?>

<table>
    <tr>
        <th>Username</th>
        <th>Subject</th>
        <th>Message</th>
        <th>Date</th>
    </tr>

    <?php foreach ($queries as $q): ?>
    <tr>
        <td><?php echo htmlspecialchars($q["username"]); ?></td>
        <td><?php echo htmlspecialchars($q["subject"]); ?></td>
        <td><?php echo htmlspecialchars($q["message"]); ?></td>
        <td><?php echo $q["created_at"]; ?></td>
    </tr>
    <?php endforeach; ?>

</table>

<?php endif; ?>

<?php include("../includes/footer.php"); ?>
