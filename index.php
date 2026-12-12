<?php
require "config/db.php";
require "includes/lang_init.php";
require "includes/functions.php";

$cats_sql = "SELECT id, name_ar, name_en FROM categories ORDER BY id ASC";
$cats = mysqli_query($conn, $cats_sql);

$q = isset($_GET['q']) ? trim($_GET['q']) : "";
$cat_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$status = isset($_GET['status']) ? $_GET['status'] : "";

$q_safe = mysqli_real_escape_string($conn, $q);
$status_safe = mysqli_real_escape_string($conn, $status);

$sql = "SELECT r.id, r.user_id, r.title, r.description, r.city, r.status, r.created_at,
               u.full_name AS owner_name, c.name_ar AS cat_ar, c.name_en AS cat_en
        FROM requests r
        JOIN users u ON r.user_id = u.id
        JOIN categories c ON r.category_id = c.id
        WHERE u.is_active = 1";

if ($q != "") {
    $sql .= " AND r.title LIKE '%$q_safe%'";
}
if ($cat_id > 0) {
    $sql .= " AND r.category_id = $cat_id";
}
if ($status != "") {
    $sql .= " AND r.status = '$status_safe'";
}

$sql .= " ORDER BY r.id DESC";
$reqs = mysqli_query($conn, $sql);

$page_title = $t['home'];
require "includes/header.php";
?>

<section class="hero-split">
    <div class="hero-content">
        <h1 class="hero-heading">
            <?php echo $t['hero_title_1']; ?>
            <span class="hero-accent"><?php echo $t['hero_title_2']; ?></span>
        </h1>
        <p class="hero-desc"><?php echo $t['tagline']; ?></p>
        <div class="hero-buttons">
            <?php if (isset($_SESSION['user_id'])) { ?>
                <a href="add_request.php" class="btn btn-primary">+ <?php echo $t['add_request']; ?></a>
            <?php } else { ?>
                <a href="register.php" class="btn btn-primary"><?php echo $t['register']; ?></a>
            <?php } ?>
            <a href="#requests-section" class="btn btn-outline"><?php echo $t['browse_requests']; ?></a>
        </div>
    </div>

    <div class="hero-visual">
        <div class="hero-glow"></div>
        <div class="hero-logo-card glass">
            <img src="assets/images/<?php echo ($lang == "ar") ? "ar-logo.png" : "en-logo.png"; ?>" alt="<?php echo $t['site_name']; ?>" class="hero-main-logo">
        </div>
        <div class="hero-float-card float-top">
            <span class="float-icon float-icon-orange">★</span>
            <span class="float-text">+1 <?php echo $t['zeina_unit']; ?></span>
        </div>
        <div class="hero-float-card float-bottom">
            <span class="float-icon float-icon-green">✓</span>
            <span class="float-text"><?php echo $t['status_resolved']; ?></span>
        </div>
    </div>
</section>

<div id="requests-section" class="section-head-center">
    <h2 class="section-heading"><?php echo $t['latest_requests']; ?></h2>
</div>

<form method="GET" action="index.php" class="filter-bar glass">
    <input type="text" name="q" class="input" placeholder="<?php echo $t['search_placeholder']; ?>" value="<?php echo $q; ?>">

    <select name="category" class="select">
        <option value="0"><?php echo $t['all_categories']; ?></option>
        <?php while ($c = mysqli_fetch_assoc($cats)) { ?>
            <option value="<?php echo $c['id']; ?>" <?php if ($cat_id == $c['id']) { echo "selected"; } ?>>
                <?php echo ($lang == "ar") ? $c['name_ar'] : $c['name_en']; ?>
            </option>
        <?php } ?>
    </select>

    <select name="status" class="select">
        <option value=""><?php echo $t['all_statuses']; ?></option>
        <option value="open" <?php if ($status == "open") { echo "selected"; } ?>><?php echo $t['status_open']; ?></option>
        <option value="in_progress" <?php if ($status == "in_progress") { echo "selected"; } ?>><?php echo $t['status_in_progress']; ?></option>
        <option value="resolved" <?php if ($status == "resolved") { echo "selected"; } ?>><?php echo $t['status_resolved']; ?></option>
    </select>

    <button type="submit" class="btn btn-navy"><?php echo $t['filter']; ?></button>
</form>

<?php if (mysqli_num_rows($reqs) == 0) { ?>
    <div class="empty-state glass"><?php echo $t['no_requests']; ?></div>
<?php } else { ?>
    <div class="cards-grid">
        <?php while ($r = mysqli_fetch_assoc($reqs)) { ?>
            <article class="card glass">
                <div class="card-top">
                    <span class="chip"><?php echo ($lang == "ar") ? $r['cat_ar'] : $r['cat_en']; ?></span>
                    <span class="badge <?php echo status_badge_class($r['status']); ?>"><?php echo status_label($r['status'], $t); ?></span>
                </div>

                <h2 class="card-title"><?php echo $r['title']; ?></h2>
                <p class="card-excerpt"><?php echo $r['description']; ?></p>

                <div class="card-meta">
                    <span><?php echo $r['owner_name']; ?></span>
                    <?php if (!empty($r['city'])) { ?>
                        <span>· <?php echo $r['city']; ?></span>
                    <?php } ?>
                </div>

                <?php
                $is_owner = (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $r['user_id']);
                $show_help = ($r['status'] == "open" && !$is_owner);
                ?>
                <div class="card-actions">
                    <span class="card-date"><?php echo date("Y-m-d", strtotime($r['created_at'])); ?></span>
                    <a href="request_details.php?id=<?php echo $r['id']; ?>" class="btn <?php echo $show_help ? "btn-primary" : "btn-outline"; ?> btn-sm">
                        <?php echo $show_help ? $t['i_can_help'] : $t['details']; ?>
                    </a>
                </div>
            </article>
        <?php } ?>
    </div>
<?php } ?>

<?php
require "includes/footer.php";
mysqli_close($conn);
?>
