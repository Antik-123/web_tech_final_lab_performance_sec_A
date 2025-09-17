<?php
require_once "./models/employer.php";

$result = readEmployers($conn);
$totalEmployers = mysqli_num_rows($result);


$recentSql = "SELECT * FROM employers ORDER BY id DESC LIMIT 5";
$recentResult = mysqli_query($conn, $recentSql);
?>

<div class="container">
    <h2>Welcome, <?= $_SESSION['admin'] ?> </h2>
    <p>This is your admin dashboard.</p>

   
    <div class="stats-box">
        <h3> Quick Stats</h3>
        <p><b>Total Employers:</b> <?= $totalEmployers ?></p>
    </div>

    
    <div class="recent-box">
        <h3> Recent Employers</h3>
        <ul>
            <?php while($row = mysqli_fetch_assoc($recentResult)) { ?>
                <li><b><?= $row['name'] ?></b> (<?= $row['company'] ?>)</li>
            <?php } ?>
        </ul>
    </div>

   
    <div class="actions-box">
        <h3> Quick Actions</h3>
        <ul>
            <li><a href="index.php?view=employer_list"> Manage Employers (CRUD)</a></li>
            <li><a href="index.php?view=employer_form"> Add Employer</a></li>
            <li><a href="controllers/Controller.php?action=logout"> Logout</a></li>
        </ul>
    </div>
</div>
