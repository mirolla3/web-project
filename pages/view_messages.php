<?php
// Shows stored messages (proves data retrieval). Remove or password-protect before sharing widely.
require "db.php";
$result = $conn->query("SELECT id, name, email, subject, message, created_at FROM contact_messages ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Messages</title>
  <link rel="stylesheet" href="../styles/contact.css">
</head>
<body>
  <main class="container">
    <section class="card">
      <h2>Received messages</h2>
      <table class="info-table">
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th></tr>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= (int)$row["id"] ?></td>
            <td><?= htmlspecialchars($row["name"]) ?></td>
            <td><?= htmlspecialchars($row["email"]) ?></td>
            <td><?= htmlspecialchars($row["subject"]) ?></td>
            <td><?= htmlspecialchars($row["message"]) ?></td>
            <td><?= htmlspecialchars($row["created_at"]) ?></td>
          </tr>
        <?php endwhile; ?>
      </table>
      <p><a href="home.php">Back to Home</a></p>
    </section>
  </main>
</body>
</html>
