<?php
require "config/db.php";
require "includes/auth_check.php";
require "includes/lang_init.php";
require "includes/functions.php";

$uid = (int)$_SESSION['user_id'];

$user_res = mysqli_query($conn, "SELECT full_name, email, zeina_points FROM users WHERE id = $uid");
$user = mysqli_fetch_assoc($user_res);

$my_reqs = mysqli_query($conn, "SELECT id, title, status, created_at FROM requests WHERE user_id = $uid ORDER BY id DESC");
$my_helps = mysqli_query($conn, "SELECT id, title, status, created_at FROM requests WHERE helper_id = $uid ORDER BY id DESC");

$page_title = $t['profile'];
require "includes/header.php";
?>

<section class="panel glass profile-header">
    <div>
        <h1 class="page-title"><?php echo $user['full_name']; ?></h1>
        <p class="page-subtitle"><?php echo $user['email']; ?></p>
    </div>

    <div class="zeina-box">
        <div class="zeina-count"><?php echo (int)$user['zeina_points']; ?></div>
        <div class="zeina-label">
            <?php echo $t['zeina_points']; ?> (<?php echo $t['zeina_unit']; ?>)
        </div>
    </div>
</section>

<h2 class="section-title"><?php echo $t['my_requests']; ?></h2>
<?php if (mysqli_num_rows($my_reqs) == 0) { ?>
    <div class="empty-state glass"><?php echo $t['no_my_requests']; ?></div>
<?php } else { ?>
    <div class="cards-grid">
        <?php while ($r = mysqli_fetch_assoc($my_reqs)) { ?>
            <article class="card glass">
                <div class="card-top">
                    <span class="badge <?php echo status_badge_class($r['status']); ?>"><?php echo status_label($r['status'], $t); ?></span>
                    <span class="card-date"><?php echo date("Y-m-d", strtotime($r['created_at'])); ?></span>
                </div>
                <h3 class="card-title"><?php echo $r['title']; ?></h3>
                <a href="request_details.php?id=<?php echo $r['id']; ?>" class="btn btn-outline btn-sm"><?php echo $t['details']; ?></a>
            </article>
        <?php } ?>
    </div>
<?php } ?>

<h2 class="section-title"><?php echo $t['my_helps']; ?></h2>
<?php if (mysqli_num_rows($my_helps) == 0) { ?>
    <div class="empty-state glass"><?php echo $t['no_my_helps']; ?></div>
<?php } else { ?>
    <div class="cards-grid">
        <?php while ($h = mysqli_fetch_assoc($my_helps)) { ?>
            <article class="card glass">
                <div class="card-top">
                    <span class="badge <?php echo status_badge_class($h['status']); ?>"><?php echo status_label($h['status'], $t); ?></span>
                    <span class="card-date"><?php echo date("Y-m-d", strtotime($h['created_at'])); ?></span>
                </div>
                <h3 class="card-title"><?php echo $h['title']; ?></h3>
                <a href="request_details.php?id=<?php echo $h['id']; ?>" class="btn btn-outline btn-sm"><?php echo $t['details']; ?></a>
            </article>
        <?php } ?>
    </div>
<?php } ?>

<?php
require "includes/footer.php";
mysqli_close($conn);
?>
