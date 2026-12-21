<?php
// =====================================================
// summary.php  — Module 3: Admin Panel
// Complaint summary report: totals by status,
// by category and by priority. Can be printed.
// =====================================================
require "config.php";
requireRole("admin");

// ---------- Totals by status ----------
$byStatus = [];
foreach ($STATUSES as $s) {
    $byStatus[$s] = 0;
}
$result = db_query("SELECT status, COUNT(*) AS total FROM complaints GROUP BY status");
while ($row = mysqli_fetch_assoc($result)) {
    $byStatus[$row["status"]] = $row["total"];
}
$total = array_sum($byStatus);

// Resolution rate = resolved / total (avoid dividing by zero)
$resolvedRate = $total > 0 ? round($byStatus["Resolved"] / $total * 100) : 0;

// ---------- Totals by category (LEFT JOIN keeps categories with 0) ----------
$byCategory = mysqli_fetch_all(db_query(
    "SELECT cat.name, cat.color, COUNT(c.id) AS total
     FROM categories cat
     LEFT JOIN complaints c ON c.category_id = cat.id
     GROUP BY cat.id
     ORDER BY total DESC"
), MYSQLI_ASSOC);

// ---------- Totals by priority ----------
$byPriority = ["High" => 0, "Medium" => 0, "Low" => 0];
$result = db_query("SELECT priority, COUNT(*) AS total FROM complaints GROUP BY priority");
while ($row = mysqli_fetch_assoc($result)) {
    $byPriority[$row["priority"]] = $row["total"];
}

$pageTitle = "Summary Report";
$layout    = "admin";
$active    = "summary";
include "includes/header.php";
?>

<!-- Page banner -->
<section class="hero">
    <div>
        <p class="hero-eyebrow">Report</p>
        <h1>Complaint summary</h1>
        <p class="hero-sub">Generated on <?= date("d M Y, h:i A") ?></p>
    </div>
    <button onclick="window.print()" class="hero-pill no-print">Print report</button>
</section>

<!-- Totals -->
<div class="stats">
    <div class="stat stat-total">
        <span class="stat-label">Total</span>
        <span class="stat-num"><?= $total ?></span>
    </div>
    <?php foreach ($byStatus as $label => $count): ?>
        <div class="stat stat-<?= statusClass($label) ?>">
            <span class="stat-label"><?= e($label) ?></span>
            <span class="stat-num"><?= $count ?></span>
        </div>
    <?php endforeach; ?>
</div>

<!-- Resolution rate -->
<section class="card">
    <div class="card-head">
        <div>
            <h2>Resolution rate</h2>
            <p>Resolved complaints out of all complaints.</p>
        </div>
    </div>
    <div class="card-body">
        <div class="meter meter-lg">
            <div class="meter-fill" style="width: <?= $resolvedRate ?>%"></div>
            <span class="meter-text"><?= $resolvedRate ?>%</span>
        </div>
    </div>
</section>

<div class="grid-2">

    <!-- By category -->
    <section class="card">
        <div class="card-head">
            <div>
                <h2>By category</h2>
                <p>Share of all complaints.</p>
            </div>
        </div>
        <table class="data">
            <thead>
                <tr><th>Category</th><th>Complaints</th><th>Share</th></tr>
            </thead>
            <tbody>
                <?php foreach ($byCategory as $row): ?>
                    <?php $share = $total > 0 ? round($row["total"] / $total * 100) : 0; ?>
                    <tr>
                        <td><span class="cat-tag" style="background: <?= e($row["color"]) ?>"><?= e($row["name"]) ?></span></td>
                        <td class="td-strong"><?= $row["total"] ?></td>
                        <td>
                            <div class="share-cell">
                                <div class="meter meter-soft">
                                    <div class="meter-fill" style="width: <?= $share ?>%"></div>
                                </div>
                                <span class="share-text"><?= $share ?>%</span>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <!-- By priority -->
    <section class="card">
        <div class="card-head">
            <div>
                <h2>By priority</h2>
                <p>How urgent the complaints are.</p>
            </div>
        </div>
        <table class="data">
            <thead>
                <tr><th>Priority</th><th>Complaints</th><th>Share</th></tr>
            </thead>
            <tbody>
                <?php foreach ($byPriority as $label => $count): ?>
                    <tr>
                        <td><span class="prio prio-<?= strtolower($label) ?>"><?= $label ?></span></td>
                        <td class="td-strong"><?= $count ?></td>
                        <td><?= $total > 0 ? round($count / $total * 100) : 0 ?>%</td>
                    </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td>Total</td>
                    <td><?= $total ?></td>
                    <td>100%</td>
                </tr>
            </tbody>
        </table>
    </section>
</div>

<?php include "includes/footer.php"; ?>
