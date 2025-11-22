<?php
session_start();
include("../api/connect.php");

/* ✅ 防止非 Admin 進入 */
if(!isset($_SESSION['userdata']) || $_SESSION['userdata']['role'] != 0){
    header("location:../index.php");
    exit;
}

/* 讀取候選人 */
$candidates = mysqli_query($connect, "SELECT * FROM user WHERE role = 2");
$data = mysqli_fetch_all($candidates, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../css/stylesheet.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<!-- ✅ HEADER -->
<div class="admin-header">
    <h1>Admin Dashboard</h1>
    <a href="logout.php">
        <button class="admin-logout-btn logout-btn">Logout</button>
    </a>
</div>

<div class="admin-container">

    <!-- ✅ RESULT BAR CHART -->
    <div class="admin-box">
        <h2>Current Voting Result</h2>
        <canvas id="resultChart"></canvas>
    </div>

    <!-- ✅ ADD CANDIDATE -->
    <div class="admin-box">
        <h2>Add Candidate</h2>
        <form action="../api/add_candidate.php" method="POST" enctype="multipart/form-data" class="admin-form">
            <input type="text" name="name" placeholder="Candidate Name" required>
            <textarea name="info" placeholder="Candidate Information"></textarea>
            <input type="file" name="photo" required>
            <button type="submit" class="btn-add">Add Candidate</button>
        </form>
    </div>

    <!-- ✅ MANAGE CANDIDATE -->
    <div class="admin-box">
        <h2>Manage Candidates</h2>

        <?php foreach($data as $c){ ?>
        <div class="candidate-row">

            <img src="../uploads/<?php echo $c['photo']; ?>" class="candidate-thumb">

            <div class="candidate-admin-info">
                <strong><?php echo $c['name']; ?></strong><br>
                Votes: <?php echo $c['votes']; ?><br>
                Info: <?php echo $c['info']; ?>

                <form action="../api/update_candidate.php" method="POST">
                    <input type="hidden" name="cid" value="<?php echo $c['id']; ?>">
                    <textarea name="info"><?php echo $c['info']; ?></textarea>
                    <button class="btn-edit">Update Info</button>
                </form>

                <form action="../api/delete_candidate.php" method="POST">
                    <input type="hidden" name="cid" value="<?php echo $c['id']; ?>">
                    <button class="btn-delete">Delete</button>
                </form>
            </div>
        </div>
        <?php } ?>

    </div>

</div>

<script>
const ctx = document.getElementById('resultChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_column($data,'name')); ?>,
        datasets: [{
            label: 'Votes',
            data: <?php echo json_encode(array_column($data,'votes')); ?>,
            backgroundColor: '#E67E22'
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero:true,
                ticks:{ stepSize:1 }
            }
        }
    }
});
</script>

</body>
</html>
