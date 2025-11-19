<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: login.php");

include 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $degree = mysqli_real_escape_string($conn, $_POST['degree']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $sql = "INSERT INTO students (name, email,degree, course, phone,address) VALUES ('$name', '$email','$degree' ,'$course', '$phone','$address')";
    mysqli_query($conn, $sql);
}

header("Location: view_students.php");
exit;
?>
