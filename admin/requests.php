<?php
require "../config/db.php";
require "../includes/auth_check.php";
if ($_SESSION['role'] != "admin") {
    header("Location: ../index.php");
    exit();
}

require "../includes/lang_init.php";
require "../includes/functions.php";

$success = isset($_GET['deleted']) ? $t['request_deleted'] : "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $req_id = isset($_POST['request_id']) ? (int)$_POST['request_id'] : 0;
    if ($req_id > 0) {
        mysqli_query($conn, "DELETE FROM requests WHERE id = $req_id");
    }
    header("Location: requests.php?deleted=1");
    exit();
}

$sql = "SELECT r.id, r.title, r.status, u.full_name AS owner_name, c.name_ar AS cat_ar, c.name_en AS cat_en
        FROM requests r
        INNER JOIN users u ON r.user_id = u.id
        INNER JOIN categories c ON r.category_id = c.id
        ORDER BY r.created_at DESC";
$res = mysqli_query($conn, $sql);

$base = "../";
$page_title = $t['requests_manage'];
require "../includes/header.php";
?>

<div class="page-head">
    <h1 class="page-title"><?php echo $t['requests_manage']; ?></h1>
</div>

<nav class="admin-nav">
    <a href="dashboard.php" class="btn btn-outline btn-sm"><?php echo $t['dashboard']; ?></a>
    <a href="users.php" class="btn btn-outline btn-sm"><?php echo $t['users_manage']; ?></a>
    <a href="requests.php" class="btn btn-outline btn-sm active"><?php echo $t['requests_manage']; ?></a>
    <a href="categories.php" class="btn btn-outline btn-sm"><?php echo $t['categories_manage']; ?></a>
</nav>

<?php if ($success != "") { ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php } ?>

<div class="table-wrap glass">
    <table class="data-table">
        <thead>
            <tr>
                <th><?php echo $t['request_title']; ?></th>
                <th><?php echo $t['posted_by']; ?></th>
                <th><?php echo $t['category']; ?></th>
                <th><?php echo $t['status']; ?></th>
                <th><?php echo $t['actions']; ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($res) == 0) { ?>
                <tr>
                    <td colspan="5" class="table-empty">—</td>
                </tr>
            <?php } else { ?>
                <?php while ($r = mysqli_fetch_assoc($res)) { ?>
                    <tr>
                        <td>
                            <a href="../request_details.php?id=<?php echo $r['id']; ?>" class="table-link">
                                <?php echo $r['title']; ?>
                            </a>
                        </td>
                        <td><?php echo $r['owner_name']; ?></td>
                        <td><span class="chip"><?php echo ($lang == "ar") ? $r['cat_ar'] : $r['cat_en']; ?></span></td>
                        <td><span class="badge <?php echo status_badge_class($r['status']); ?>"><?php echo status_label($r['status'], $t); ?></span></td>
                        <td>
                            <form method="POST" action="requests.php" style="display:inline;" onsubmit="return confirm('<?php echo $t['confirm_delete']; ?>');">
                                <input type="hidden" name="request_id" value="<?php echo $r['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm"><?php echo $t['delete']; ?></button>
                            </form>
                        </td>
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
