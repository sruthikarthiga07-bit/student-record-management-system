<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: login.php");

include 'config.php';

if(!isset($_GET['id'])) {
    header("Location: view_students.php");
    exit;
}

$id = intval($_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
if(mysqli_num_rows($res) == 0) {
    header("Location: view_students.php");
    exit;
}
$student = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="container">
<?php include 'topbar.php'; ?>
<div class="card">
    <h2>Edit Student</h2>
    <form action="update_student.php" method="POST" class="form">
        <input type="hidden" name="id" value="<?= htmlspecialchars($student['id']) ?>">
        <label>Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>">
        <label>Degree</label>
        <input type="degree" name="degree" value="<?= htmlspecialchars($student['degree']) ?>">
        <label>Course</label>
        <input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>">
        <label>Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($student['phone']) ?>">
        <label>Address</label>
        <input type="address" name="address" value="<?= htmlspecialchars($student['address']) ?>">
        <div class="actions">
            <button type="submit" name="update" class="btn">Update</button>
            <a href="view_students.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
</body>
</html>
