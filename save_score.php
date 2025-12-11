<?php
include 'db.php';

$name = isset($_POST['name']) ? $_POST['name'] : '';
$score = isset($_POST['score']) ? intval($_POST['score']) : 0;

if ($name !== '') {
    $stmt = $conn->prepare("INSERT INTO scores (name, score) VALUES (?, ?)");
    $stmt->bind_param("si", $name, $score);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
?>