<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: login.php");

include 'config.php';

if(isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $degree = mysqli_real_escape_string($conn, $_POST['degree']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $sql = "UPDATE students SET name='$name', email='$email', degree='$degree',course='$course', phone='$phone',address='$address' WHERE id=$id";
    mysqli_query($conn, $sql);
}

header("Location: view_students.php");
exit;
?>
