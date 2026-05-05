<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $q1 = $_POST['q1'];
    $q2 = $_POST['q2'];
    $q3 = $_POST['q3'];

    $stmt = $conn->prepare("INSERT INTO responses (user_id, q1, q2, q3) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $q1, $q2, $q3);
    $stmt->execute();

    echo "<script>alert('Survey submitted successfully!');window.location='survey.php';</script>";
}
?>
