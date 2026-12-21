<?php
// =====================================================
// register.php  — Module 1: Authentication
// Students create their own account here.
// (The admin account is added by database.sql)
// =====================================================
require "config.php";

$errors = [];
$name = $reg_no = $email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Read the form values
    $name     = trim($_POST["name"] ?? "");
    $reg_no   = trim($_POST["reg_no"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm"] ?? "";

    // 2. Validate them
    if ($name === "")   $errors[] = "Name is required.";
    if ($reg_no === "") $errors[] = "Registration number is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email address.";
    if (strlen($password) < 6)  $errors[] = "Password must be at least 6 characters.";
    if ($password !== $confirm) $errors[] = "Passwords do not match.";

    // 3. Check the email is not already used
    if (empty($errors)) {
        $result = db_query("SELECT id FROM users WHERE email = ?", "s", [$email]);
        if (mysqli_num_rows($result) > 0) {
            $errors[] = "This email is already registered.";
        }
    }

    // 4. Save the new student
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);   // never save plain passwords
        db_query(
            "INSERT INTO users (name, email, reg_no, password, role) VALUES (?, ?, ?, ?, 'student')",
            "ssss",
            [$name, $email, $reg_no, $hash]
        );

        setFlash("success", "Account created! Please log in.");
        header("Location: login.php");
        exit;
    }
}

$pageTitle = "Register";
$layout    = "auth";
include "includes/header.php";
?>

<div class="uni-auth">

    <!-- Left side: campus photo (same as the login page) -->
    <section class="uni-hero">
        <img src="assets/img/campus.jpg" alt="COMSATS University Islamabad, Sahiwal Campus">
        <div class="uni-hero-text">
            <h2>Sahiwal</h2>
            <p class="uni-campus">Campus</p>
            <p class="uni-hero-sub">Create your student account to report classroom,<br>lab, furniture, electricity and internet issues.</p>
        </div>
    </section>

    <!-- Right side: sign up form -->
    <section class="uni-side">
        <form method="POST" class="uni-form" novalidate>
            <h1>Create student account</h1>
            <p class="uni-lead">Fill in your details to start submitting complaints.</p>

            <?php if (!empty($errors)): ?>
                <div class="flash flash-error">
                    <?php foreach ($errors as $err): ?>
                        <div>&bull; <?= e($err) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <label class="uni-field">
                <span>Full name</span>
                <input type="text" name="name" value="<?= e($name) ?>" placeholder="Ali Khan">
            </label>

            <label class="uni-field">
                <span>Registration number</span>
                <input type="text" name="reg_no" value="<?= e($reg_no) ?>" placeholder="FA23-BSE-001">
            </label>

            <label class="uni-field">
                <span>Email</span>
                <input type="email" name="email" value="<?= e($email) ?>" placeholder="name@cuisahiwal.edu.pk">
            </label>

            <div class="uni-row">
                <label class="uni-field">
                    <span>Password</span>
                    <input type="password" name="password" placeholder="Min 6 characters">
                </label>
                <label class="uni-field">
                    <span>Confirm password</span>
                    <input type="password" name="confirm" placeholder="Repeat password">
                </label>
            </div>

            <button type="submit" class="uni-btn">Create account</button>
            <p class="uni-foot">Already registered? <a href="login.php">Sign in</a></p>
        </form>
    </section>
</div>

<?php include "includes/footer.php"; ?>
