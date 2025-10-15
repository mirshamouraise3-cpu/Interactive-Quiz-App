<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    exit("Unauthorized");
}

$user_id = $_SESSION['user_id'];
$score = intval($_POST['score']);

$sql = "UPDATE details SET mark = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $score, $user_id);
$stmt->execute();

echo "Score saved";
?>
