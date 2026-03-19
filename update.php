<?php
include 'config.php';
$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];
$query = "UPDATE students SET 
          name='$name', email='$email', course='$course'
          WHERE id=$id";
mysqli_query($conn, $query);
header("Location: index.php");
?>