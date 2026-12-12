<?php
require "../config/db.php";
require "../includes/auth_check.php";
if ($_SESSION['role'] != "admin") {
    header("Location: ../index.php");
    exit();
}

require "../includes/lang_init.php";

$total_users_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM users"));
$total_requests_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM requests"));
$resolved_requests_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM requests WHERE status = 'resolved'"));

$total_users = $total_users_row['cnt'];
$total_requests = $total_requests_row['cnt'];
$resolved_requests = $resolved_requests_row['cnt'];

$top_res = mysqli_query($conn, "SELECT full_name, email, zeina_points FROM users WHERE zeina_points > 0 ORDER BY zeina_points DESC LIMIT 10");

$base = "../";
$page_title = $t['dashboard'];
require "../includes/header.php";
?>

<div class="page-head">
    <h1 class="page-title"><?php echo $t['dashboard']; ?></h1>
</div>

<nav class="admin-nav">
    <a href="dashboard.php" class="btn btn-outline btn-sm active"><?php echo $t['dashboard']; ?></a>
    <a href="users.php" class="btn btn-outline btn-sm"><?php echo $t['users_manage']; ?></a>
    <a href="requests.php" class="btn btn-outline btn-sm"><?php echo $t['requests_manage']; ?></a>
    <a href="categories.php" class="btn btn-outline btn-sm"><?php echo $t['categories_manage']; ?></a>
</nav>

<div class="stats-grid">
    <div class="stat-card glass">
        <div class="stat-value"><?php echo (int)$total_users; ?></div>
        <div class="stat-label"><?php echo $t['total_users']; ?></div>
    </div>
    <div class="stat-card glass">
        <div class="stat-value"><?php echo (int)$total_requests; ?></div>
        <div class="stat-label"><?php echo $t['total_requests']; ?></div>
    </div>
    <div class="stat-card glass">
        <div class="stat-value"><?php echo (int)$resolved_requests; ?></div>
        <div class="stat-label"><?php echo $t['resolved_requests']; ?></div>
    </div>
</div>

<h2 class="section-title"><?php echo $t['top_helpers']; ?></h2>
<div class="table-wrap glass">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th><?php echo $t['full_name']; ?></th>
                <th><?php echo $t['email']; ?></th>
                <th><?php echo $t['zeina_points']; ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($top_res) == 0) { ?>
                <tr>
                    <td colspan="4" class="table-empty">—</td>
                </tr>
            <?php } else { ?>
                <?php $i = 1; while ($h = mysqli_fetch_assoc($top_res)) { ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $h['full_name']; ?></td>
                        <td><?php echo $h['email']; ?></td>
                        <td><strong><?php echo (int)$h['zeina_points']; ?></strong> <?php echo $t['zeina_unit']; ?></td>
                    </tr>
                <?php } ?>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php
require "../includes/footer.php";
mysqli_close($conn);
?>
