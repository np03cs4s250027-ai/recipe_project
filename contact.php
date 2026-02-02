<?php
session_start();
require_once("../config/db.php");

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $subject = trim($_POST["subject"]);
    $userMessage = trim($_POST["message"]);

    if (!empty($subject) && !empty($userMessage)) {

        $stmt = $pdo->prepare("INSERT INTO queries (username, subject, message) VALUES (?, ?, ?)");
        $stmt->execute([
            $_SESSION["user"],
            $subject,
            $userMessage
        ]);

        $message = "Your query has been submitted successfully.";
    } else {
        $message = "Please fill all fields.";
    }
}

include("../includes/header.php");
?>

<h2>Contact Us</h2>

<div class="contact-info">
    <p><strong>Email:</strong> support@recipedatabase.com</p>
    <p>If you have any questions regarding recipes, ingredients, or suggestions,
    please send us a message below. Our admin will respond as soon as possible.</p>
</div>

<?php if ($message): ?>
    <div class="success"><?php echo $message; ?></div>
<?php endif; ?>

<form method="POST">

    <label>Subject</label>
    <input type="text" name="subject" required>

    <label>Your Message</label>
    <textarea name="message" required></textarea>

    <button type="submit" class="btn-primary">Send Message</button>

</form>

<?php include("../includes/footer.php"); ?>
