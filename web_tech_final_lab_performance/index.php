<?php
session_start();
require_once "config.php";

$view = $_GET['view'] ?? "dashboard";   // default to dashboard

// force login before anything
if (!isset($_SESSION['admin']) && $view != "login" && $view != "register") {
    $view = "login";
}

include "views/$view.php";
?>
<link rel="stylesheet" href="assets/script.css">
<script src="assets/script.js"></script>

