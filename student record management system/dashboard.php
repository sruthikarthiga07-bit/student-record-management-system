<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: login.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="container">

<?php include 'topbar.php'; ?>

<div class="card">
    <h2>Welcome, <?= $_SESSION['admin']; ?></h2>

    <div style="text-align:center; margin: top 50px;">
        <a href="add_student.php" class="btn">Add Student</a>
        <a href="view_students.php" class="btn btn-secondary">View Students</a>
    </div>
</div>

</body>
</html>
