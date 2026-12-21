<?php
// index.php — sends the user to the right page
require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
} elseif ($_SESSION["role"] === "admin") {
    header("Location: admin_dashboard.php");
} else {
    header("Location: student_dashboard.php");
}
exit;
