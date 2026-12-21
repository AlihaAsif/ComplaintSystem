<?php
// logout.php — ends the session and goes back to login
require "config.php";

session_unset();
session_destroy();

header("Location: login.php");
exit;
