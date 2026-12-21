<?php
// =====================================================
// new_complaint.php  — Module 2: Complaint Management
// Form where a student submits a new complaint.
// =====================================================
require "config.php";
requireRole("student");

// Load categories for the picker
$categories = mysqli_fetch_all(db_query("SELECT * FROM categories ORDER BY id"), MYSQLI_ASSOC);

$errors = [];
$category_id = "";
$location = "";
$description = "";
$priority = "Medium";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Read the form
    $category_id = (int) ($_POST["category_id"] ?? 0);
    $location    = trim($_POST["location"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $priority    = $_POST["priority"] ?? "Medium";

    // 2. Validate
    $validCategory = false;
    foreach ($categories as $cat) {
        if ($cat["id"] == $category_id) $validCategory = true;
    }
    if (!$validCategory) $errors[] = "Please choose a category.";
    if ($location === "") $errors[] = "Location is required (e.g. Room 12, Lab 3).";
    if (strlen($description) < 10) $errors[] = "Description must be at least 10 characters.";
    if (!in_array($priority, $PRIORITIES)) $errors[] = "Please choose a valid priority.";

    // 3. Save
    if (empty($errors)) {
        db_query(
            "INSERT INTO complaints (user_id, category_id, location, description, priority)
             VALUES (?, ?, ?, ?, ?)",
            "iisss",
            [$_SESSION["user_id"], $category_id, $location, $description, $priority]
        );
        $newId = mysqli_insert_id($conn);

        setFlash("success", "Ticket " . ticketNo($newId) . " submitted. You can track it below.");
        header("Location: student_dashboard.php");
        exit;
    }
}

$pageTitle = "New Complaint";
$layout    = "student";
$active    = "new";
include "includes/header.php";
?>

<!-- Page banner -->
<section class="hero">
    <div>
        <p class="hero-eyebrow">New complaint</p>
        <h1>Submit a complaint</h1>
        <p class="hero-sub">Tell us what needs fixing on campus. The admin will update its status.</p>
    </div>
</section>

<section class="card card-narrow">
    <div class="card-head">
        <div>
            <h2>Complaint form</h2>
            <p>All fields are required.</p>
        </div>
    </div>

    <form method="POST" class="card-body" novalidate>

        <?php if (!empty($errors)): ?>
            <div class="flash flash-error">
                <?php foreach ($errors as $err): ?>
                    <div>&bull; <?= e($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Category: pill buttons (radio) with the category colour -->
        <p class="label">Category</p>
        <div class="choices">
            <?php foreach ($categories as $cat): ?>
                <label class="choice">
                    <input type="radio" name="category_id" value="<?= $cat["id"] ?>"
                        <?= $category_id == $cat["id"] ? "checked" : "" ?>>
                    <span><i style="background: <?= e($cat["color"]) ?>"></i><?= e($cat["name"]) ?></span>
                </label>
            <?php endforeach; ?>
        </div>

        <label class="field">
            <span class="label">Location</span>
            <input type="text" name="location" value="<?= e($location) ?>" placeholder="e.g. Room 12, Block B / Lab 3">
        </label>

        <!-- Priority: 3 pill buttons -->
        <p class="label">Priority</p>
        <div class="choices">
            <?php foreach ($PRIORITIES as $p): ?>
                <label class="choice">
                    <input type="radio" name="priority" value="<?= $p ?>" <?= $priority === $p ? "checked" : "" ?>>
                    <span><?= $p ?></span>
                </label>
            <?php endforeach; ?>
        </div>

        <label class="field">
            <span class="label">Describe the problem <small id="charCount">0 / 500</small></span>
            <textarea name="description" id="description" rows="5" maxlength="500"
                placeholder="e.g. Two ceiling fans are not working since Monday."><?= e($description) ?></textarea>
        </label>

        <div class="form-actions">
            <a href="student_dashboard.php" class="btn btn-light">Cancel</a>
            <button type="submit" class="btn">Submit complaint</button>
        </div>
    </form>
</section>

<script>
    // Live character counter for the description box
    const box = document.getElementById("description");
    const counter = document.getElementById("charCount");

    function updateCount() {
        counter.textContent = box.value.length + " / 500";
    }
    box.addEventListener("input", updateCount);
    updateCount();
</script>

<?php include "includes/footer.php"; ?>
