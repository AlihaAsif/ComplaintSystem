<?php
// =====================================================
// includes/ticket.php
// Shows the details of ONE complaint as a card.
// Expects a variable $c (one row from the complaints query)
// with: id, created_at, category_name, color, location,
//       description, priority, status, admin_remark,
//       student_name, reg_no, email
// =====================================================
?>
<section class="card">
    <div class="card-head">
        <div>
            <h2>Complaint details</h2>
            <p>Ticket <?= ticketNo($c["id"]) ?></p>
        </div>
        <span class="badge badge-<?= statusClass($c["status"]) ?>"><?= e($c["status"]) ?></span>
    </div>

    <dl class="details">
        <dt>Category</dt>
        <dd><span class="cat-tag" style="background: <?= e($c["color"]) ?>"><?= e($c["category_name"]) ?></span></dd>

        <dt>Location</dt>
        <dd class="td-strong"><?= e($c["location"]) ?></dd>

        <dt>Priority</dt>
        <dd><span class="prio prio-<?= strtolower($c["priority"]) ?>"><?= e($c["priority"]) ?></span></dd>

        <dt>Problem</dt>
        <dd><?= nl2br(e($c["description"])) ?></dd>

        <dt>Student</dt>
        <dd>
            <span class="td-strong"><?= e($c["student_name"]) ?></span>
            <div class="td-sub"><?= e($c["reg_no"]) ?> · <?= e($c["email"]) ?></div>
        </dd>

        <dt>Submitted</dt>
        <dd><?= date("d M Y, h:i A", strtotime($c["created_at"])) ?></dd>

        <dt>Admin remark</dt>
        <dd><?= $c["admin_remark"] ? e($c["admin_remark"]) : "—" ?></dd>
    </dl>
</section>
