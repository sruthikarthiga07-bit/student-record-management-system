<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: login.php");

include 'config.php';

$search = '';
if(isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $sql = "SELECT * FROM students WHERE name LIKE '%$search%' OR email LIKE '%$search%' ORDER BY id DESC";
} else {
    $sql = "SELECT * FROM students ORDER BY id DESC";
}
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>All Students</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="container">
<?php include 'topbar.php'; ?>
<div class="card">
    <h2>All Students</h2>
    <p style="text-align:center; color:#666; margin-bottom:15px;">
    Manage, search and edit students easily.
</p>

    <div class="controls">
        <form method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search by name or email" value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn">Search</button>
            <a href="view_students.php" class="btn btn-secondary">Clear</a>
        </form>
        <a href="add_student.php" class="btn" style="padding:8px 16px;">+ Add Student</a>

    </div>

    <table class="styled-table">
        <thead>
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Degree</th><th>Course</th><th>Phone</th><th>Address</th><th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['degree']) ?></td>
            <td><?= htmlspecialchars($row['course']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td>
                <a class="link" href="edit_student.php?id=<?= $row['id'] ?>">Edit</a> |
                <a class="link danger" href="delete_student.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this student?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>
