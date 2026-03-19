<?php
include 'config.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>
<form action="update.php" method="POST">
<input type="hidden" name="id" value="<?= $row['id'] ?>">
Name: <input type="text" name="name" value="<?= $row['name'] ?>"><br><br>
Email: <input type="email" name="email" value="<?= $row['email'] ?>"><br><br>
Course: <input type="text" name="course" value="<?= $row['course'] ?>"><br><br>
<button type="submit">Update</button>
</form>