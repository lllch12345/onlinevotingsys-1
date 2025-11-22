<?php
session_start();
include("../api/connect.php");

if(!isset($_SESSION['userdata'])){
    header("location:../");
    exit;
}

$uid = $_SESSION['userdata']['id'];

// Refresh user data
$user_query = mysqli_query($connect,"SELECT * FROM user WHERE id='$uid'");
$userdata = mysqli_fetch_assoc($user_query);
$_SESSION['userdata'] = $userdata;

// Get candidates
$groups = mysqli_query($connect,"SELECT * FROM user WHERE role=2");
$groupsdata = mysqli_fetch_all($groups, MYSQLI_ASSOC);

$status = ($userdata['status'] == 0)
    ? "<span style='color:red;font-weight:bold;'>Not Voted</span>"
    : "<span style='color:green;font-weight:bold;'>Voted</span>";
?>
<!DOCTYPE html>
<html>
<head>
<title>Voting Page</title>
<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    background:#FFF3E0;
}

/* HEADER */
.header{
    position:relative;
    text-align:center;
    padding:20px 0 10px 0;
}

.header h1{
    margin:0;
    font-size:28px;
}

.logout-btn{
    position:absolute;
    right:30px;
    top:20px;
    background:#E67E22;
    color:white;
    padding:12px 30px;
    border:none;
    border-radius:12px;
    font-size:18px;
    cursor:pointer;
}

/* LAYOUT */
.container{
    display:flex;
    justify-content:space-between;
    padding:20px 40px;
}

/* LEFT PANEL */
.left-panel{
    width:28%;
    background:white;
    border-radius:15px;
    padding:20px;
    text-align:left;
}

.left-panel img{
    display:block;
    margin:0 auto 15px;
}

/* RIGHT PANEL */
.right-panel{
    width:65%;
    background:white;
    border-radius:15px;
    padding:20px;
}

.right-panel h2{
    margin-top:0;
}

/* CANDIDATE BOX */
.candidate{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    border-bottom:1px solid #ddd;
    padding:15px 0;
    height:140px;
}

.candidate-info{
    width:70%;
}

.candidate-img{
    width:25%;
    text-align:right;
}

.candidate-img img{
    width:90px;
    height:90px;
    object-fit:cover;
    border-radius:10px;
}

/* BUTTONS */
.vote-btn{
    background:#E67E22;
    color:white;
    padding:8px 18px;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

.voted-btn{
    background:green;
    color:white;
    padding:8px 18px;
    border:none;
    border-radius:8px;
}

.reset-btn{
    margin-top:6px;
    background:#c0392b;
    color:white;
    padding:6px 15px;
    border:none;
    border-radius:8px;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="header">
    <h1>Voting Page</h1>
    <a href="logout.php"><button class="logout-btn">Logout</button></a>
</div>

<div class="container">

<!-- LEFT PANEL -->
<div class="left-panel">
    <img src="../uploads/<?php echo $userdata['photo']; ?>" width="120">
    <b>Name:</b> <?php echo $userdata['name']; ?><br><br>
    <b>ID:</b> <?php echo $userdata['studentid']; ?><br><br>
    <b>Status:</b> <?php echo $status; ?>
</div>

<!-- RIGHT PANEL -->
<div class="right-panel">
<h2>Vote Candidates</h2>

<?php foreach($groupsdata as $group){ ?>
<div class="candidate">

    <div class="candidate-info">
        <b><?php echo $group['name']; ?></b><br>
        Votes: <?php echo $group['votes']; ?><br>
        Info: <?php echo $group['info']; ?><br><br>

        <?php if($userdata['status'] == 0){ ?>
            <form method="POST" action="../api/vote.php">
                <input type="hidden" name="gid" value="<?php echo $group['id']; ?>">
                <button class="vote-btn">Vote</button>
            </form>
        <?php } else { ?>
            <?php if($userdata['voted_group'] == $group['id']){ ?>
                <button class="voted-btn" disabled>Voted</button>
                <form method="POST" action="../api/reset_vote.php">
                    <button class="reset-btn">Reset Vote</button>
                </form>
            <?php } ?>
        <?php } ?>
    </div>

    <div class="candidate-img">
        <img src="../uploads/<?php echo $group['photo']; ?>">
    </div>

</div>
<?php } ?>

</div>
</div>

</body>
</html>
