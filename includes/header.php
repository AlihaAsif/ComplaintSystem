<?php
// =====================================================
// includes/header.php
// Top part of every page.
// Before including, set:
//   $pageTitle = "Page name";
//   $layout    = "auth" | "student" | "admin";
//   $active    = key of the current menu item (optional)
// =====================================================
require_once __DIR__ . "/icons.php";

$active = $active ?? "";

// Menu items for each role: key => [file, label, icon, icon colour]
$menus = [
    "student" => [
        "dashboard" => ["student_dashboard.php", "Dashboard",      "grid",  "#3B82F6"],
        "new"       => ["new_complaint.php",     "New Complaint",  "plus",  "#10B981"],
    ],
    "admin" => [
        "complaints" => ["admin_dashboard.php", "Complaints",     "list",  "#3B82F6"],
        "summary"    => ["summary.php",         "Summary Report", "chart", "#A855F7"],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> · Complaint Portal</title>

    <!-- Fonts: Inter (main text) + JetBrains Mono (welcome line, ticket numbers) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="layout-<?= e($layout) ?>">

<?php if ($layout === "student" || $layout === "admin"): ?>
<div class="portal">

    <!-- ===== Navy header (same for both roles, menu changes) ===== -->
    <header class="portal-header">
        <div class="ph-top">
            <a href="index.php" class="ph-brand">
                <img src="assets/img/cui-logo.png" alt="COMSATS logo">
                <span><b>COMSATS UNIVERSITY</b><small>ISLAMABAD</small></span>
            </a>
            <p class="ph-welcome">
                Welcome : <?= e($_SESSION["name"]) ?>
                <?php if (!empty($_SESSION["reg_no"])): ?> / <?= e($_SESSION["reg_no"]) ?><?php endif; ?>
            </p>
        </div>

        <div class="ph-nav-row">
            <nav class="ph-nav">
                <?php foreach ($menus[$layout] as $key => $item): ?>
                    <a href="<?= $item[0] ?>" class="<?= $active === $key ? 'active' : '' ?>">
                        <span class="nav-ico" style="background: <?= $item[3] ?>"><?= icon($item[2]) ?></span>
                        <?= $item[1] ?>
                    </a>
                <?php endforeach; ?>

                <a href="logout.php" class="logout">
                    <span class="nav-ico" style="background: #EF4444"><?= icon("logout") ?></span>
                    Logout
                </a>
            </nav>

            <!-- profile box with the user's initials -->
            <div class="ph-avatar" title="<?= e($_SESSION["name"]) ?>">
                <?= e(initials($_SESSION["name"])) ?>
                <small><?= $layout === "admin" ? "Admin" : "Student" ?></small>
            </div>
        </div>
    </header>

    <main class="portal-main">

<?php else: ?>
    <main>
<?php endif; ?>
