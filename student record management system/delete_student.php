<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: login.php");

include 'config.php';

if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM students WHERE id = $id");
}

header("Location: view_students.php");
exit;
?>
