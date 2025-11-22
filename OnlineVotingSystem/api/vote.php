<?php
session_start();
include("connect.php");

if(!isset($_SESSION['userdata'])){
    header("location:../");
    exit;
}

if(!isset($_POST['gid'])){
    header("location:../routes/dashboard.php");
    exit;
}

$uid = $_SESSION['userdata']['id'];
$gid = $_POST['gid'];

// 1️⃣ Increase vote count for the selected candidate
mysqli_query($connect, "UPDATE user SET votes = votes + 1 WHERE id = '$gid'");

// 2️⃣ Mark voter as voted and store voted candidate
mysqli_query($connect, "UPDATE user SET status = 1, voted_group = '$gid' WHERE id = '$uid'");

// 3️⃣ Refresh session data
$user_query = mysqli_query($connect, "SELECT * FROM user WHERE id='$uid'");
$_SESSION['userdata'] = mysqli_fetch_assoc($user_query);

// 4️⃣ Redirect back to dashboard
header("Location: ../routes/dashboard.php");
exit;
?>
