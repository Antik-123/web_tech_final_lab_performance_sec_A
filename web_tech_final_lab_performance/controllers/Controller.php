<?php
require_once "../config.php";
require_once "../models/employer.php";

$action = $_GET['action'] ?? '';

switch ($action) {
    case "login":
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $u = mysqli_real_escape_string($conn, $username);
    $p = mysqli_real_escape_string($conn, $password);

    $sql = "SELECT * FROM admins WHERE username='$u' AND password='$p'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        session_start();
        $_SESSION['admin'] = $u;
        header("Location: ../index.php?view=dashboard");
        exit;
    } else {
        header("Location: ../index.php?view=login&error=1");
        exit;
    }

    case "create_employer":
        createEmployer($conn, $_POST);
        header("Location: ../index.php?view=employer_list");
        exit;
    case "update_employer":
        updateEmployer($conn, $_POST['id'], $_POST);
        header("Location: ../index.php?view=employer_list");
        exit;
    case "delete_employer":
        $id = $_GET['id'] ?? null;
        if ($id) {
            deleteEmployer($conn, (int)$id);
        }
        header("Location: ../index.php?view=employer_list");
        exit;
    case "search_employer":
        $q = $_GET['q'] ?? '';
        $result = readEmployers($conn, $q);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<li>";
                echo "<span><b>".htmlspecialchars($row['name'])."</b> (".htmlspecialchars($row['company']).")</span>";
                echo "<span>";
                echo "<a href=\"index.php?view=employer_form&id=" . $row['id'] . "\"> Edit</a> ";
                echo "<a href=\"controllers/Controller.php?action=delete_employer&id=" . $row['id'] . "\" onclick=\"return confirm('Delete this employer?')\">❌ Delete</a>";
                echo "</span>";
                echo "</li>";
            }
        }
        exit;
    case "register_admin":
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $u = mysqli_real_escape_string($conn, $username);
        $p = mysqli_real_escape_string($conn, $password);
        $sql = "INSERT INTO admins(username, password) VALUES('$u','$p')";
        mysqli_query($conn, $sql);
        header("Location: ../index.php?view=login");
        exit;
    case "logout":
        session_start();
        session_destroy();
        header("Location: ../index.php?view=login");
        exit;
    default:
        header("Location: ../index.php");
        exit;
}
?>
