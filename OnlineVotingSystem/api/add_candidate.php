<?php
session_start();
include("connect.php");

$name = $_POST['name'];
$info = $_POST['info'];

$photo = $_FILES['photo']['name'];
$tmp = $_FILES['photo']['tmp_name'];

move_uploaded_file($tmp, "../uploads/".$photo);

mysqli_query($connect, "
INSERT INTO user (name, photo, role, votes, status, info)
VALUES ('$name', '$photo', 2, 0, 0, '$info')
");

header("Location: ../routes/admin_dashboard.php");
