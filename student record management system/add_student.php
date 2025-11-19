<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: login.php");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="container">
<?php include 'topbar.php'; ?>
<div class="card">
    <h2>Add Student</h2>
    <form action="insert_student.php" method="POST" class="form">
        <label>Name</label>
        <input type="text" name="name" required>
        <label>Email</label>
        <input type="email" name="email">
        <label>Degree</label>
        <input type="text" name="degree">
        <label>Course</label>
        <input type="text" name="course">
        <label>Phone</label>
        <input type="text" name="phone">
         <label>Address</label>
        <input type="text" name="address">
        <div class="actions">
            <button type="submit" class="btn">Save</button>
            <a href="view_students.php" class="btn btn-secondary">Back</a>
        </div>
    </form>
</div>
</body>
</html>
