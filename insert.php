<?php
include 'config.php';
$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];
$query = "INSERT INTO students (name, email, course)
          VALUES ('$name', '$email', '$course')";
mysqli_query($conn, $query);
header("Location: index.php");
?>