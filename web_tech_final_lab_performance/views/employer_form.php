<?php
// make sure config + model are loaded so $conn exists
require_once "config.php";
require_once "models/employer.php";

$id = $_GET['id'] ?? "";
$data = ["name"=>"", "company"=>"", "contact"=>"", "username"=>"", "password"=>""];

if ($id) {
    $result = mysqli_query($conn, "SELECT * FROM employers WHERE id=".(int)$id);
    if ($row = mysqli_fetch_assoc($result)) {
        $data = $row;
    }
}

$action_url = $id ? "controllers/Controller.php?action=update_employer" 
                  : "controllers/Controller.php?action=create_employer";
?>
<div class="container">
    <h2><?= $id ? "Edit Employer" : "Add Employer" ?></h2>
    <form method="POST" action="<?= $action_url ?>" onsubmit="return validateForm()">
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="text" name="name" value="<?= htmlspecialchars($data['name']) ?>" placeholder="Employer Name" required>
        <input type="text" name="company" value="<?= htmlspecialchars($data['company']) ?>" placeholder="Company Name" required>
        <input type="text" name="contact" value="<?= htmlspecialchars($data['contact']) ?>" placeholder="Contact No">
        <input type="text" name="username" value="<?= htmlspecialchars($data['username']) ?>" placeholder="Username" required>
        <input type="password" name="password" value="<?= htmlspecialchars($data['password']) ?>" placeholder="Password" required>
        <button type="submit">Save</button>
    </form>
    <br>
    <a href="index.php?view=employer_list">⬅ Back to List</a>
</div>
