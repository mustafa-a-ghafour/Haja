<?php
require "../config/db.php";
require "../includes/auth_check.php";
if ($_SESSION['role'] != "admin") {
    header("Location: ../index.php");
    exit();
}

require "../includes/lang_init.php";

$success = isset($_GET['updated']) ? $t['user_updated'] : "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $target_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
    $new_status = (isset($_POST['is_active']) && $_POST['is_active'] == 1) ? 1 : 0;

    if ($target_id > 0 && $target_id != $_SESSION['user_id']) {
        mysqli_query($conn, "UPDATE users SET is_active = $new_status WHERE id = $target_id");
    }

    header("Location: users.php?updated=1");
    exit();
}

$res = mysqli_query($conn, "SELECT id, full_name, email, role, is_active, zeina_points FROM users ORDER BY created_at DESC");

$base = "../";
$page_title = $t['users_manage'];
require "../includes/header.php";
?>

<div class="page-head">
    <h1 class="page-title"><?php echo $t['users_manage']; ?></h1>
</div>

<nav class="admin-nav">
    <a href="dashboard.php" class="btn btn-outline btn-sm"><?php echo $t['dashboard']; ?></a>
    <a href="users.php" class="btn btn-outline btn-sm active"><?php echo $t['users_manage']; ?></a>
    <a href="requests.php" class="btn btn-outline btn-sm"><?php echo $t['requests_manage']; ?></a>
    <a href="categories.php" class="btn btn-outline btn-sm"><?php echo $t['categories_manage']; ?></a>
</nav>

<?php if ($success != "") { ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php } ?>

<div class="table-wrap glass">
    <table class="data-table">
        <thead>
            <tr>
                <th><?php echo $t['full_name']; ?></th>
                <th><?php echo $t['email']; ?></th>
                <th><?php echo $t['role']; ?></th>
                <th><?php echo $t['zeina_unit']; ?></th>
                <th><?php echo $t['status']; ?></th>
                <th><?php echo $t['actions']; ?></th>
            </tr>
        </thead>
        <tbody>
            <?php while ($u = mysqli_fetch_assoc($res)) { ?>
                <tr>
                    <td><?php echo $u['full_name']; ?></td>
                    <td><?php echo $u['email']; ?></td>
                    <td><span class="chip"><?php echo $u['role']; ?></span></td>
                    <td><?php echo (int)$u['zeina_points']; ?></td>
                    <td>
                        <?php if ($u['is_active'] == 1) { ?>
                            <span class="badge badge-resolved"><?php echo $t['active']; ?></span>
                        <?php } else { ?>
                            <span class="badge badge-open"><?php echo $t['banned']; ?></span>
                        <?php } ?>
                    </td>
                    <td>
                        <?php if ($u['id'] != $_SESSION['user_id']) { ?>
                            <form method="POST" action="users.php" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                <input type="hidden" name="is_active" value="<?php echo ($u['is_active'] == 1) ? 0 : 1; ?>">
                                <button type="submit" class="btn btn-sm <?php echo ($u['is_active'] == 1) ? "btn-danger" : "btn-success"; ?>">
                                    <?php echo ($u['is_active'] == 1) ? $t['ban'] : $t['activate']; ?>
                                </button>
                            </form>
                        <?php } else { ?>
                            —
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php
require "../includes/footer.php";
mysqli_close($conn);
?>
