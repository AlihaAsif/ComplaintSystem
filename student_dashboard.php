<?php
// =====================================================
// student_dashboard.php  — Module 2: Complaint Management
// Shows the logged-in student's own complaints in a table.
// The status tabs above the table filter the list.
// =====================================================
require "config.php";
requireRole("student");

$userId = $_SESSION["user_id"];

// ---------- Count complaints per status (for the tabs) ----------
$counts = ["All" => 0];
foreach ($STATUSES as $s) {
    $counts[$s] = 0;
}

$result = db_query(
    "SELECT status, COUNT(*) AS total FROM complaints WHERE user_id = ? GROUP BY status",
    "i",
    [$userId]
);
while ($row = mysqli_fetch_assoc($result)) {
    $counts[$row["status"]] = $row["total"];
    $counts["All"] += $row["total"];
}

// ---------- Which status is selected? ----------
$filter = $_GET["status"] ?? "All";
if ($filter !== "All" && !in_array($filter, $STATUSES)) {
    $filter = "All";   // ignore unknown values
}

// ---------- Load the complaints ----------
$sql = "SELECT c.*, cat.name AS category_name, cat.color
        FROM complaints c
        JOIN categories cat ON cat.id = c.category_id
        WHERE c.user_id = ?";
$types  = "i";
$params = [$userId];

if ($filter !== "All") {
    $sql .= " AND c.status = ?";
    $types .= "s";
    $params[] = $filter;
}
$sql .= " ORDER BY c.created_at DESC";

$complaints = mysqli_fetch_all(db_query($sql, $types, $params), MYSQLI_ASSOC);

$pageTitle = "Dashboard";
$layout    = "student";
$active    = "dashboard";
include "includes/header.php";
?>

<!-- Page banner -->
<section class="hero">
    <div>
        <p class="hero-eyebrow">Dashboard</p>
        <h1>My complaints</h1>
        <p class="hero-sub">Track the status of every complaint you have submitted.</p>
    </div>
    <span class="hero-pill"><?= $counts["All"] ?> complaints</span>
</section>

<?php showFlash(); ?>

<!-- Complaints list card -->
<section class="card">
    <div class="card-head">
        <div>
            <h2>Complaints list</h2>
            <p>Use the tabs to filter by status.</p>
        </div>
        <a href="new_complaint.php" class="pill-btn"><span class="dot"></span> New complaint</a>
    </div>

    <!-- Status tabs -->
    <div class="tabs">
        <?php foreach ($counts as $label => $total): ?>
            <a href="?status=<?= urlencode($label) ?>" class="tab <?= $filter === $label ? 'active' : '' ?>">
                <?= e($label) ?> <b><?= $total ?></b>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($complaints)): ?>
        <div class="empty">
            <p class="empty-title">No complaints here yet.</p>
            <p>Something broken on campus? Submit your first complaint.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>Ticket No</th>
                        <th>Category</th>
                        <th>Location &amp; problem</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th>Admin remark</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($complaints as $c): ?>
                        <tr>
                            <td class="td-strong mono nowrap"><?= ticketNo($c["id"]) ?></td>
                            <td><span class="cat-tag" style="background: <?= e($c["color"]) ?>"><?= e($c["category_name"]) ?></span></td>
                            <td>
                                <span class="td-strong"><?= e($c["location"]) ?></span>
                                <div class="td-sub"><?= e($c["description"]) ?></div>
                            </td>
                            <td><span class="prio prio-<?= strtolower($c["priority"]) ?>"><?= e($c["priority"]) ?></span></td>
                            <td><span class="badge badge-<?= statusClass($c["status"]) ?>"><?= e($c["status"]) ?></span></td>
                            <td class="nowrap"><?= date("d M Y", strtotime($c["created_at"])) ?></td>
                            <td class="td-sub"><?= $c["admin_remark"] ? e($c["admin_remark"]) : "—" ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php include "includes/footer.php"; ?>
