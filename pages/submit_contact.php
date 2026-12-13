<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.php");
    exit;
}

$name    = trim($_POST["name"] ?? "");
$email   = trim($_POST["email"] ?? "");
$subject = trim($_POST["subject"] ?? "");
$message = trim($_POST["message"] ?? "");

$errors = [];
if (strlen($name) < 2)                          $errors[] = "Name is too short.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email is not valid.";
if (strlen($subject) < 3)                       $errors[] = "Subject is too short.";
if (strlen($message) < 10)                      $errors[] = "Message is too short.";

$ok = false;
if (!$errors) {
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);
    $ok = $stmt->execute();
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Message status</title>
  <link rel="stylesheet" href="../styles/contact.css">
</head>
<body>
  <main class="container">
    <section class="card form-card">
      <?php if ($ok): ?>
        <h2>Thank you, <?= htmlspecialchars($name) ?>!</h2>
        <p>Your message was received. We will reply to <?= htmlspecialchars($email) ?> soon.</p>
      <?php else: ?>
        <h2>Message not sent</h2>
        <ul>
          <?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?>
          <?php if (!$errors): ?><li>A server error occurred. Please try again.</li><?php endif; ?>
        </ul>
      <?php endif; ?>
      <p><a href="contact.php">Back to Contact</a> · <a href="home.php">Back to Home</a></p>
    </section>
  </main>
</body>
</html>
