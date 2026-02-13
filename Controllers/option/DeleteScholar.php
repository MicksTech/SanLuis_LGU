<?php
session_start();
include_once __DIR__ . "/../Connection/db_conn.php";

if (!isset($_SESSION['username'])) {
    die("Unauthorized access.");
}

if (!isset($conn)) {
    die("Database connection not found.");
}

/* =====================
   DELETE ALL RECORDS
===================== */
$sql = "DELETE  FROM table_lgu";

if ($conn->query($sql) === TRUE) {
    $message = "All scholar records deleted successfully.";
} else {
    $message = "Error deleting records: " . $conn->error;
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Records</title>
</head>
<body>

    <h3><?= htmlspecialchars($message) ?></h3>

    <a href="../view/viewTable.php">⬅ Back to Scholar List</a>

</body>
</html>
