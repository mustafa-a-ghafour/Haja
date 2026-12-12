<?php
if (!isset($base)) {
    $base = "";
}
$logo = ($lang == "ar") ? "ar-logo.png" : "en-logo.png";
$next_lang = ($lang == "ar") ? "en" : "ar";
$title_text = isset($page_title) ? $page_title : $t['site_name'];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title_text; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/style.css?v=11">
</head>
<body class="lang-<?php echo $lang; ?>">

    <div class="bg-orbs">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
    </div>

    <header class="navbar">
        <div class="container nav-inner">
            <a href="<?php echo $base; ?>index.php" class="brand">
                <img src="<?php echo $base; ?>assets/images/<?php echo $logo; ?>" alt="<?php echo $t['site_name']; ?>" class="brand-logo">
            </a>

            <button class="nav-toggle" id="navToggle" type="button">
                <span></span><span></span><span></span>
            </button>

            <nav class="nav-links" id="navLinks">
                <div class="nav-center">
                    <a href="<?php echo $base; ?>index.php" class="nav-link"><?php echo $t['home']; ?></a>
                    <?php if (isset($_SESSION['user_id'])) { ?>
                        <a href="<?php echo $base; ?>profile.php" class="nav-link"><?php echo $t['profile']; ?></a>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") { ?>
                            <a href="<?php echo $base; ?>admin/dashboard.php" class="nav-link nav-admin"><?php echo $t['admin_panel']; ?></a>
                        <?php } ?>
                        <a href="<?php echo $base; ?>logout.php" class="nav-link nav-logout"><?php echo $t['logout']; ?></a>
                    <?php } else { ?>
                        <a href="<?php echo $base; ?>login.php" class="nav-link"><?php echo $t['login']; ?></a>
                    <?php } ?>
                </div>

                <div class="nav-actions">
                    <?php if (isset($_SESSION['user_id'])) { ?>
                        <a href="<?php echo $base; ?>add_request.php" class="btn btn-primary btn-sm">+ <?php echo $t['add_request']; ?></a>
                    <?php } else { ?>
                        <a href="<?php echo $base; ?>register.php" class="btn btn-primary btn-sm"><?php echo $t['register']; ?></a>
                    <?php } ?>
                    <a href="<?php echo $base; ?>switch_lang.php?lang=<?php echo $next_lang; ?>" class="lang-btn"><?php echo $t['lang_switch']; ?></a>
                </div>
            </nav>
        </div>
    </header>

    <main class="container main-content">
