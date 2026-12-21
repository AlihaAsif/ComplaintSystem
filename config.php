<?php
// =====================================================
// config.php
// Every page includes this file first.
// It starts the session, connects to MySQL and
// holds a few small helper functions.
// =====================================================

session_start();

// ---------- Database settings (XAMPP defaults) ----------
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";              // XAMPP root has no password by default
$DB_NAME = "complaint_system";

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// The 4 possible complaint statuses (same order as in the database)
$STATUSES = ["Pending", "In Progress", "Resolved", "Rejected"];

// The 3 priority levels
$PRIORITIES = ["Low", "Medium", "High"];


// ---------- Helper functions ----------

/**
 * Run a SQL query safely using a prepared statement.
 * $types  = letters for each value: "s" = string, "i" = integer
 * $params = array of values that replace the ? marks
 * Returns the result for SELECT queries.
 */
function db_query($sql, $types = "", $params = [])
{
    global $conn;
    $stmt = mysqli_prepare($conn, $sql);

    if ($types !== "") {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt);
}

/** Make text safe to print inside HTML (stops script injection). */
function e($text)
{
    return htmlspecialchars($text ?? "", ENT_QUOTES, "UTF-8");
}

/** Turn a complaint id into a ticket number, e.g. 7 -> #CMP-0007 */
function ticketNo($id)
{
    return "#CMP-" . str_pad($id, 4, "0", STR_PAD_LEFT);
}

/** Turn a status into a CSS class, e.g. "In Progress" -> "in-progress" */
function statusClass($status)
{
    return strtolower(str_replace(" ", "-", $status));
}

/** Only let users with the given role open the page. */
function requireRole($role)
{
    if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== $role) {
        header("Location: login.php");
        exit;
    }
}

/** Save a one-time message to show on the next page. */
function setFlash($type, $message)
{
    $_SESSION["flash"] = ["type" => $type, "message" => $message];
}

/** Show the saved message (if any) and then remove it. */
function showFlash()
{
    if (isset($_SESSION["flash"])) {
        $flash = $_SESSION["flash"];
        echo '<div class="flash flash-' . e($flash["type"]) . '">' . e($flash["message"]) . '</div>';
        unset($_SESSION["flash"]);
    }
}
