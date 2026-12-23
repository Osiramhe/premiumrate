<?php
// Include database connection file
require __DIR__ . "/../db-conn.php";

$coin = isset($_POST["coin"]) && is_string($_POST["coin"]) ? trim($_POST["coin"]) : "";
$stmt = $conn->prepare("SELECT price FROM coins WHERE name = ?");
if ($stmt) {
  $stmt->bind_param("s", $coin);
  $stmt->execute();
  $result = $stmt->get_result();
  while ($row = $result->fetch_assoc()) {
    echo htmlspecialchars($row["price"], ENT_QUOTES, "UTF-8");
  }
}
$conn->close();

?>
