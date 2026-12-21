<?php
// =====================================================
// admin_dashboard.php  — Module 3: Admin Panel
// Lists ALL complaints with search + filters.
// Click a row to open it and update the status.
// =====================================================
require "config.php";
requireRole("admin");

$categories = mysqli_fetch_all(db_query("SELECT * FROM categories ORDER BY id"), MYSQLI_ASSOC);

// ---------- Read the filter values from the URL ----------
$search   = trim($_GET["q"] ?? "");
$status   = $_GET["status"] ?? "";
$category = $_GET["category"] ?? "";

// ---------- Build the query step by step ----------
$sql = "SELECT c.*, u.name AS student_name, u.reg_no,
               cat.name AS category_name, cat.color
        FROM complaints c
        JOIN users u        ON u.id = c.user_id
        JOIN categories cat ON cat.id = c.category_id
        WHERE 1 = 1";
$types  = "";
$params = [];

if ($status !== "" && in_array($status, $STATUSES)) {
    $sql .= " AND c.status = ?";
    $types .= "s";
    $params[] = $status;
}

if ($category !== "") {
    $sql .= " AND c.category_id = ?";
    $types .= "i";
    $params[] = (int) $category;
}

if ($search !== "") {
    // search in location, description and student name
    $sql .= " AND (c.location LIKE ? OR c.description LIKE ? OR u.name LIKE ?)";
    $like = "%" . $search . "%";
    $types .= "sss";
    array_push($params, $like, $like, $like);
}

// Order: open complaints first, then High priority, then newest
$sql .= " ORDER BY FIELD(c.status, 'Pending', 'In Progress', 'Resolved', 'Rejected'),
                   FIELD(c.priority, 'High', 'Medium', 'Low'),
                   c.created_at DESC";

$complaints = mysqli_fetch_all(db_query($sql, $types, $params), MYSQLI_ASSOC);

// ---------- Quick counts for the status cards ----------
$counts = [];
foreach ($STATUSES as $s) {
    $counts[$s] = 0;
}
$result = db_query("SELECT status, COUNT(*) AS total FROM complaints GROUP BY status");
while ($row = mysqli_fetch_assoc($result)) {
    $counts[$row["status"]] = $row["total"];
}

$pageTitle = "Complaints";
$layout    = "admin";
$active    = "complaints";
include "includes/header.php";
?>

<!-- Page banner -->
<section class="hero">
    <div>
        <p class="hero-eyebrow">Admin dashboard</p>
        <h1>All complaints</h1>
        <p class="hero-sub">Select a row to open the complaint and update its status.</p>
    </div>
    <span class="hero-pill"><?= array_sum($counts) ?> complaints</span>
</section>

<?php showFlash(); ?>

<!-- Status count cards (click to filter) -->
<div class="stats">
    <?php foreach ($counts as $label => $total): ?>
        <a href="?status=<?= urlencode($label) ?>" class="stat stat-<?= statusClass($label) ?> <?= $status === $label ? 'active' : '' ?>">
            <span class="stat-label"><?= e($label) ?></span>
            <span class="stat-num"><?= $total ?></span>
        </a>
    <?php endforeach; ?>
</div>

<!-- Complaints list card -->
<section class="card">
    <div class="card-head">
        <div>
            <h2>Complaints list</h2>
            <p>Search or filter, then open a row to manage it.</p>
        </div>
        <a href="summary.php" class="pill-btn"><span class="dot"></span> Summary report</a>
    </div>

    <!-- Search + filters -->
    <form method="GET" class="filter-bar">
        <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search location, description or student...">

        <select name="status">
            <option value="">All statuses</option>
            <?php foreach ($STATUSES as $s): ?>
                <option value="<?= $s ?>" <?= $status === $s ? "selected" : "" ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>

        <select name="category">
            <option value="">All categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat["id"] ?>" <?= $category == $cat["id"] ? "selected" : "" ?>><?= e($cat["name"]) ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn">Filter</button>
        <a href="admin_dashboard.php" class="btn btn-light">Reset</a>
    </form>

    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th>Ticket No</th>
                    <th>Student</th>
                    <th>Category</th>
                    <th>Location</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Submitted</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($complaints)): ?>
                    <tr><td colspan="7" class="empty">No complaints match these filters.</td></tr>
                <?php endif; ?>

                <?php foreach ($complaints as $c): ?>
                    <tr class="clickable" onclick="location.href='view_complaint.php?id=<?= $c["id"] ?>'">
                        <td class="td-strong mono nowrap"><?= ticketNo($c["id"]) ?></td>
                        <td>
                            <span class="td-strong"><?= e($c["student_name"]) ?></span>
                            <div class="td-sub"><?= e($c["reg_no"]) ?></div>
                        </td>
                        <td><span class="cat-tag" style="background: <?= e($c["color"]) ?>"><?= e($c["category_name"]) ?></span></td>
                        <td><?= e($c["location"]) ?></td>
                        <td><span class="prio prio-<?= strtolower($c["priority"]) ?>"><?= e($c["priority"]) ?></span></td>
                        <td><span class="badge badge-<?= statusClass($c["status"]) ?>"><?= e($c["status"]) ?></span></td>
                        <td class="nowrap"><?= date("d M Y, h:i A", strtotime($c["created_at"])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <p class="card-foot">Showing <?= count($complaints) ?> complaint(s)</p>
</section>

<?php include "includes/footer.php"; ?>
