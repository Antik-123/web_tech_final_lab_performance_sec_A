<?php
require_once "models/employer.php";
$result = readEmployers($conn);
?>
<div class="container">
    <h2>Employer Management</h2>
    <div style="margin-bottom:15px;">
        <a href="index.php?view=employer_form">Add New Employer</a> |
        <a href="controllers/Controller.php?action=logout"> Logout</a>
    </div>

    <input type="text" id="search" placeholder=" Search employer...">

    <ul id="results">
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <li>
            <span><b><?= htmlspecialchars($row['name']); ?></b> (<?= htmlspecialchars($row['company']); ?>)</span>
            <span>
                <a href="index.php?view=employer_form&id=<?= $row['id']; ?>"> Edit</a>
                <a href="controllers/Controller.php?action=delete_employer&id=<?= $row['id']; ?>" onclick="return confirm('Delete this employer?')">❌ Delete</a>
            </span>
        </li>
    <?php } ?>
    </ul>
</div>
