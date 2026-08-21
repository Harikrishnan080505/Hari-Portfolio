<?php
require_once "../config/db.php";

$result = $conn->query("SELECT id, name, email, subject, message, created_at FROM messages ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portfolio Messages</title>
<style>
body{font-family:Arial;background:#0b1020;color:#eee;margin:0;padding:30px}
.container{max-width:1100px;margin:auto}h1{margin-bottom:25px}
table{width:100%;border-collapse:collapse;background:#11182b}
th,td{padding:12px;border:1px solid #26314d;text-align:left;vertical-align:top}
th{background:#17213a}td{color:#c9d1e5}
a{color:#8f9bff}
</style>
</head>
<body>
<div class="container">
<h1>Contact Messages</h1>
<table>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th></tr>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row["id"]) ?></td>
<td><?= htmlspecialchars($row["name"]) ?></td>
<td><?= htmlspecialchars($row["email"]) ?></td>
<td><?= htmlspecialchars($row["subject"]) ?></td>
<td><?= nl2br(htmlspecialchars($row["message"])) ?></td>
<td><?= htmlspecialchars($row["created_at"]) ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
<?php $conn->close(); ?>
