<?php
require "config/db.php";
require "includes/lang_init.php";
require "includes/functions.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit();
}

$sql = "SELECT r.*, u.full_name AS owner_name, h.full_name AS helper_name,
               c.name_ar AS cat_ar, c.name_en AS cat_en
        FROM requests r
        JOIN users u ON r.user_id = u.id
        JOIN categories c ON r.category_id = c.id
        LEFT JOIN users h ON r.helper_id = h.id
        WHERE r.id = $id";
$result = mysqli_query($conn, $sql);
$req = mysqli_fetch_assoc($result);

if (!$req) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    $action = isset($_POST['action']) ? $_POST['action'] : "";
    $uid = (int)$_SESSION['user_id'];

    if ($action == "help" && $req['status'] == "open" && $req['user_id'] != $uid) {
        mysqli_query($conn, "UPDATE requests SET helper_id = $uid, status = 'in_progress' WHERE id = $id");
        header("Location: request_details.php?id=" . $id);
        exit();
    }

    if ($action == "resolve" && $req['user_id'] == $uid && $req['status'] == "in_progress" && !empty($req['helper_id'])) {
        mysqli_query($conn, "UPDATE requests SET status = 'resolved', resolved_at = NOW() WHERE id = $id");
        if (!empty($req['helper_id'])) {
            $helper_id = (int)$req['helper_id'];
            mysqli_query($conn, "UPDATE users SET zeina_points = zeina_points + 1 WHERE id = $helper_id");
        }
        header("Location: request_details.php?id=" . $id);
        exit();
    }

    if ($action == "not_resolved" && $req['user_id'] == $uid && $req['status'] == "in_progress") {
        mysqli_query($conn, "UPDATE requests SET status = 'open', helper_id = NULL WHERE id = $id");
        header("Location: request_details.php?id=" . $id);
        exit();
    }

    $is_admin = (isset($_SESSION['role']) && $_SESSION['role'] == "admin");
    if ($action == "delete" && ($req['user_id'] == $uid || $is_admin)) {
        mysqli_query($conn, "DELETE FROM requests WHERE id = $id");
        header("Location: index.php");
        exit();
    }
}

$uid = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
$is_owner = ($uid > 0 && $req['user_id'] == $uid);
$is_admin = (isset($_SESSION['role']) && $_SESSION['role'] == "admin");

$page_title = $req['title'];
require "includes/header.php";
?>

<div class="form-wrap">
    <article class="panel glass details-panel">
        <div class="details-top">
            <div class="details-badges">
                <span class="chip"><?php echo ($lang == "ar") ? $req['cat_ar'] : $req['cat_en']; ?></span>
                <span class="badge <?php echo status_badge_class($req['status']); ?>"><?php echo status_label($req['status'], $t); ?></span>
            </div>
            <span class="card-date"><?php echo date("Y-m-d", strtotime($req['created_at'])); ?></span>
        </div>

        <h1 class="details-title"><?php echo $req['title']; ?></h1>

        <div class="details-desc-box">
            <div class="detail-label"><?php echo $t['request_desc']; ?></div>
            <p class="details-desc"><?php echo $req['description']; ?></p>
        </div>

        <div class="details-grid">
            <div class="detail-box">
                <div class="detail-label"><?php echo $t['posted_by']; ?></div>
                <div class="detail-value"><?php echo $req['owner_name']; ?></div>
            </div>

            <?php if (!empty($req['city'])) { ?>
                <div class="detail-box">
                    <div class="detail-label"><?php echo $t['city']; ?></div>
                    <div class="detail-value"><?php echo $req['city']; ?></div>
                </div>
            <?php } ?>

            <?php if ($uid > 0 && !empty($req['contact_info'])) { ?>
                <div class="detail-box">
                    <div class="detail-label"><?php echo $t['contact']; ?></div>
                    <div class="detail-value"><?php echo $req['contact_info']; ?></div>
                </div>
            <?php } ?>

            <?php if (!empty($req['helper_name'])) { ?>
                <div class="detail-box detail-box-helper">
                    <div class="detail-label"><?php echo $t['helper_label']; ?></div>
                    <div class="detail-value"><?php echo $req['helper_name']; ?></div>
                </div>
            <?php } ?>
        </div>

        <div class="details-actions">
            <a href="index.php" class="btn btn-outline btn-sm"><?php echo $t['back_home']; ?></a>

            <div class="details-btn-group">
                <?php if ($req['status'] == "open" && !$is_owner) { ?>
                    <form method="POST">
                        <input type="hidden" name="action" value="help">
                        <button type="submit" class="btn btn-primary"><?php echo $t['i_can_help']; ?></button>
                    </form>
                <?php } ?>

                <?php if ($is_owner && $req['status'] == "in_progress" && !empty($req['helper_id'])) { ?>
                    <form method="POST" onsubmit="return confirm('<?php echo $t['confirm_resolve']; ?>');">
                        <input type="hidden" name="action" value="resolve">
                        <button type="submit" class="btn btn-success"><?php echo $t['mark_resolved']; ?></button>
                    </form>
                <?php } ?>

                <?php if ($is_owner && $req['status'] == "in_progress") { ?>
                    <form method="POST" onsubmit="return confirm('<?php echo $t['confirm_not_resolved']; ?>');">
                        <input type="hidden" name="action" value="not_resolved">
                        <button type="submit" class="btn btn-outline btn-sm"><?php echo $t['mark_not_resolved']; ?></button>
                    </form>
                <?php } ?>

                <?php if ($is_owner || $is_admin) { ?>
                    <form method="POST" onsubmit="return confirm('<?php echo $t['confirm_delete']; ?>');">
                        <input type="hidden" name="action" value="delete">
                        <button type="submit" class="btn btn-danger btn-sm"><?php echo $t['delete_request']; ?></button>
                    </form>
                <?php } ?>
            </div>
        </div>
    </article>
</div>

<?php
require "includes/footer.php";
mysqli_close($conn);
?>
