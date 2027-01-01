<?php
include 'connect.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "Access Denied!";
    exit();
}
$id = $_POST['id'];
$stmt = $conn->prepare("DELETE FROM candidates WHERE id = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    echo "Candidate deleted successfully";
} else {
    error_log("delete_candidate.php error: " . $stmt->error);
    echo "Failed to delete candidate.";
}
$stmt->close();
$conn->close();
?>