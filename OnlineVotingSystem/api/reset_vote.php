<?php
session_start();
include("connect.php");

if(!isset($_SESSION['userdata'])){
    header("location:../");
    exit;
}

$uid = $_SESSION['userdata']['id'];

// Get which candidate user voted for
$user_query = mysqli_query($connect,"SELECT voted_group FROM user WHERE id='$uid'");
$user = mysqli_fetch_assoc($user_query);
$voted_group = $user['voted_group'];

if($voted_group != NULL){

    // 1️⃣ Decrease candidate vote count
    mysqli_query($connect,"UPDATE user SET votes = votes - 1 WHERE id='$voted_group'");

    // 2️⃣ Reset user vote status
    mysqli_query($connect,"UPDATE user SET status = 0, voted_group = NULL WHERE id='$uid'");
}

// Refresh session data
$user_query = mysqli_query($connect, "SELECT * FROM user WHERE id='$uid'");
$_SESSION['userdata'] = mysqli_fetch_assoc($user_query);

// Go back
header("Location: ../routes/dashboard.php");
exit;
?>
