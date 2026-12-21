<?php
// =====================================================
// view_complaint.php  — Module 3: Admin Panel
// Shows one complaint, lets the admin change its status,
// add a remark, and see the full status history.
// =====================================================
require "config.php";
requireRole("admin");

$id = (int) ($_GET["id"] ?? 0);

// ---------- Load the complaint ----------
function loadComplaint($id)
{
    $result = db_query(
        "SELECT c.*, u.name AS student_name, u.reg_no, u.email,
                cat.name AS category_name, cat.color
         FROM complaints c
         JOIN users u        ON u.id = c.user_id
         JOIN categories cat ON cat.id = c.category_id
         WHERE c.id = ?",
        "i",
        [$id]
    );
    return mysqli_fetch_assoc($result);
}

$c = loadComplaint($id);

if (!$c) {
    setFlash("error", "Complaint not found.");
    header("Location: admin_dashboard.php");
    exit;
}

$error = "";

// ---------- Handle the update form ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $newStatus = $_POST["status"] ?? "";
    $remark    = trim($_POST["remark"] ?? "");

    if (!in_array($newStatus, $STATUSES)) {
        $error = "Please choose a valid status.";
    } elseif ($newStatus === $c["status"] && $remark === ($c["admin_remark"] ?? "")) {
        $error = "Nothing changed. Pick a new status or write a remark.";
    } else {
        // 1. Update the complaint
        db_query(
            "UPDATE complaints SET status = ?, admin_remark = ? WHERE id = ?",
            "ssi",
            [$newStatus, $remark, $id]
        );

        // 2. Save the change in the history table
        db_query(
            "INSERT INTO status_logs (complaint_id, old_status, new_status, remark) VALUES (?, ?, ?, ?)",
            "isss",
            [$id, $c["status"], $newStatus, $remark]
        );

        setFlash("success", ticketNo($id) . " updated to \"" . $newStatus . "\".");
        header("Location: view_complaint.php?id=" . $id);
        exit;
    }
}

// ---------- Load the status history ----------
$logs = mysqli_fetch_all(
    db_query("SELECT * FROM status_logs WHERE complaint_id = ? ORDER BY changed_at DESC, id DESC", "i", [$id]),
    MYSQLI_ASSOC
);

$pageTitle = ticketNo($id);
$layout    = "admin";
$active    = "complaints";
include "includes/header.php";
?>

<a href="admin_dashboard.php" class="back-link">&larr; Back to all complaints</a>

<!-- Page banner -->
<section class="hero">
    <div>
        <p class="hero-eyebrow">Complaint</p>
        <h1><?= ticketNo($id) ?> · <?= e($c["location"]) ?></h1>
        <p class="hero-sub">Submitted by <?= e($c["student_name"]) ?> on <?= date("d M Y", strtotime($c["created_at"])) ?></p>
    </div>
    <span class="hero-pill"><?= e($c["status"]) ?></span>
</section>

<?php showFlash(); ?>

<div class="grid-2">

    <!-- Left: complaint details -->
    <?php include "includes/ticket.php"; ?>

    <!-- Right: update form + history -->
    <div>
        <section class="card">
            <div class="card-head">
                <div>
                    <h2>Update status</h2>
                    <p>The student will see the new status and remark.</p>
                </div>
            </div>

            <form method="POST" class="card-body">
                <?php if ($error): ?>
                    <div class="flash flash-error"><?= e($error) ?></div>
                <?php endif; ?>

                <p class="label">New status</p>
                <div class="choices">
                    <?php foreach ($STATUSES as $s): ?>
                        <label class="choice">
                            <input type="radio" name="status" value="<?= $s ?>" <?= $c["status"] === $s ? "checked" : "" ?>>
                            <span><i class="dot-<?= statusClass($s) ?>"></i><?= $s ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <label class="field">
                    <span class="label">Remark for the student</span>
                    <textarea name="remark" rows="3" placeholder="e.g. Electrician assigned, will be fixed by Thursday."><?= e($c["admin_remark"]) ?></textarea>
                </label>

                <button type="submit" class="btn btn-block">Save update</button>
            </form>
        </section>

        <!-- Status history -->
        <section class="card">
            <div class="card-head">
                <div>
                    <h2>Status history</h2>
                    <p>Every change is saved in the status_logs table.</p>
                </div>
            </div>

            <ol class="timeline">
                <?php foreach ($logs as $log): ?>
                    <li>
                        <span class="tl-dot dot-<?= statusClass($log["new_status"]) ?>"></span>
                        <div>
                            <p class="td-strong"><?= e($log["old_status"]) ?> &rarr; <?= e($log["new_status"]) ?></p>
                            <?php if ($log["remark"]): ?>
                                <p><?= e($log["remark"]) ?></p>
                            <?php endif; ?>
                            <p class="td-sub"><?= date("d M Y, h:i A", strtotime($log["changed_at"])) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>

                <!-- The very first event is always "submitted" -->
                <li>
                    <span class="tl-dot dot-pending"></span>
                    <div>
                        <p class="td-strong">Complaint submitted</p>
                        <p class="td-sub"><?= date("d M Y, h:i A", strtotime($c["created_at"])) ?></p>
                    </div>
                </li>
            </ol>
        </section>
    </div>
</div>

<?php include "includes/footer.php"; ?>
