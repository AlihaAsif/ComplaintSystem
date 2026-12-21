<?php
// =====================================================
// login.php  — Module 1: Authentication
// One login form for both roles (student + admin).
// After login the user goes to their own dashboard.
// Design follows the university portal theme.
// =====================================================
require "config.php";

$error = "";
$email = "";

// The form was submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $error = "Please enter both email and password.";
    } else {
        // Find the user by email
        $result = db_query("SELECT * FROM users WHERE email = ?", "s", [$email]);
        $user   = mysqli_fetch_assoc($result);

        // Check the password against the stored hash
        if ($user && password_verify($password, $user["password"])) {
            // Save the user in the session
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["name"]    = $user["name"];
            $_SESSION["role"]    = $user["role"];
            $_SESSION["reg_no"]  = $user["reg_no"];   // shown in the header "Welcome" line

            // Send to the correct dashboard
            if ($user["role"] === "admin") {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: student_dashboard.php");
            }
            exit;
        } else {
            $error = "Wrong email or password.";
        }
    }
}

$pageTitle = "Login";
$layout    = "auth";
include "includes/header.php";
?>

<div class="uni-auth">

    <!-- Left side: campus photo (the logo is part of the image) -->
    <section class="uni-hero">
        <img src="assets/img/campus.jpg" alt="COMSATS University Islamabad, Sahiwal Campus">
        <div class="uni-hero-text">
            <h2>Sahiwal</h2>
            <p class="uni-campus">Campus</p>
            <p class="uni-hero-sub">Campus Complaint &amp; Maintenance System.<br>Report and track classroom, lab and facility issues.</p>
        </div>
    </section>

    <!-- Right side: the login form -->
    <section class="uni-side">
        <form method="POST" class="uni-form" novalidate>
            <h1>Sign in to Complaint Portal</h1>
            <p class="uni-lead">Use the email and password you registered with.</p>

            <?php showFlash(); ?>
            <?php if ($error): ?>
                <div class="flash flash-error"><?= e($error) ?></div>
            <?php endif; ?>

            <label class="uni-field">
                <span>Email</span>
                <input type="email" name="email" value="<?= e($email) ?>" placeholder="name@cuisahiwal.edu.pk">
            </label>
            <p class="uni-hint">For example ali.khan@cuisahiwal.edu.pk</p>

            <label class="uni-field">
                <span>Password</span>
                <div class="uni-pass">
                    <input type="password" name="password" id="password" placeholder="Enter your password">
                    <button type="button" id="togglePass">Show</button>
                </div>
            </label>

            <button type="submit" class="uni-btn">Sign in</button>

            <p class="uni-foot">New student? <a href="register.php">Create an account</a></p>
        </form>
    </section>
</div>

<script>
    // Show / hide the password
    const passBox = document.getElementById("password");
    const toggle  = document.getElementById("togglePass");

    toggle.addEventListener("click", function () {
        if (passBox.type === "password") {
            passBox.type = "text";
            toggle.textContent = "Hide";
        } else {
            passBox.type = "password";
            toggle.textContent = "Show";
        }
    });
</script>

<?php include "includes/footer.php"; ?>
