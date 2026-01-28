<?php
require_once 'config.php';

$result = $conn->query("SELECT * FROM transactions ORDER BY id DESC");
?>
<h1>Finance Tracker</h1>
<a href="add_transaction.php">Add Transaction</a>
<table border="1">
<tr><th>ID</th><th>Description</th><th>Amount</th></tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['description'] ?></td>
  <td><?= $row['amount'] ?></td>
</tr>
<?php endwhile; ?>
</table>
