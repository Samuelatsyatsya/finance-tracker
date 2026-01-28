<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $desc = $_POST['description'];
    $amt = $_POST['amount'];
    $stmt = $conn->prepare("INSERT INTO transactions (description, amount) VALUES (?, ?)");
    $stmt->bind_param("sd", $desc, $amt);
    $stmt->execute();
    header("Location: index.php");
    exit;
}
?>
<h1>Add Transaction</h1>
<form method="POST">
  Description: <input name="description" required><br>
  Amount: <input name="amount" type="number" step="0.01" required><br>
  <button type="submit">Add</button>
</form>
