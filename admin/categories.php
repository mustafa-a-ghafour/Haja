<?php
require "../config/db.php";
require "../includes/auth_check.php";
if ($_SESSION['role'] != "admin") {
    header("Location: ../index.php");
    exit();
}

require "../includes/lang_init.php";

$error = "";
$success = "";
if (isset($_GET['added']))   $success = $t['category_added'];
if (isset($_GET['deleted'])) $success = $t['category_deleted'];
if (isset($_GET['in_use']))  $error = $t['category_in_use'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = isset($_POST['action']) ? $_POST['action'] : "";

    if ($action == "add") {
        $name_ar = mysqli_real_escape_string($conn, trim($_POST['name_ar']));
        $name_en = mysqli_real_escape_string($conn, trim($_POST['name_en']));

        if ($name_ar == "" || $name_en == "") {
            $error = $t['fill_required'];
        } else {
            mysqli_query($conn, "INSERT INTO categories (name_ar, name_en) VALUES ('$name_ar', '$name_en')");
            header("Location: categories.php?added=1");
            exit();
        }
    }

    if ($action == "delete") {
        $cat_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
        if ($cat_id > 0) {
            $chk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM requests WHERE category_id = $cat_id"));
            if ($chk['cnt'] > 0) {
                header("Location: categories.php?in_use=1");
                exit();
            }

            mysqli_query($conn, "DELETE FROM categories WHERE id = $cat_id");
            header("Location: categories.php?deleted=1");
            exit();
        }
    }
}

$res = mysqli_query($conn, "SELECT id, name_ar, name_en FROM categories ORDER BY id ASC");

$base = "../";
$page_title = $t['categories_manage'];
require "../includes/header.php";
?>

<div class="page-head">
    <h1 class="page-title"><?php echo $t['categories_manage']; ?></h1>
</div>

<nav class="admin-nav">
    <a href="dashboard.php" class="btn btn-outline btn-sm"><?php echo $t['dashboard']; ?></a>
    <a href="users.php" class="btn btn-outline btn-sm"><?php echo $t['users_manage']; ?></a>
    <a href="requests.php" class="btn btn-outline btn-sm"><?php echo $t['requests_manage']; ?></a>
    <a href="categories.php" class="btn btn-outline btn-sm active"><?php echo $t['categories_manage']; ?></a>
</nav>

<?php if ($error != "") { ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php } ?>
<?php if ($success != "") { ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php } ?>

<form method="POST" action="categories.php" class="filter-bar filter-bar-cat glass">
    <input type="hidden" name="action" value="add">
    <input type="text" name="name_ar" class="input" placeholder="<?php echo $t['name_ar']; ?>" required>
    <input type="text" name="name_en" class="input" placeholder="<?php echo $t['name_en']; ?>" required>
    <button type="submit" class="btn btn-primary btn-sm"><?php echo $t['add_category']; ?></button>
</form>

<div class="table-wrap glass">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th><?php echo $t['name_ar']; ?></th>
                <th><?php echo $t['name_en']; ?></th>
                <th><?php echo $t['actions']; ?></th>
            </tr>
        </thead>
        <tbody>
            <?php while ($c = mysqli_fetch_assoc($res)) { ?>
                <tr>
                    <td><?php echo $c['id']; ?></td>
                    <td><?php echo $c['name_ar']; ?></td>
                    <td><?php echo $c['name_en']; ?></td>
                    <td>
                        <form method="POST" action="categories.php" style="display:inline;" onsubmit="return confirm('<?php echo $t['confirm_delete']; ?>');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="category_id" value="<?php echo $c['id']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm"><?php echo $t['delete']; ?></button>
                        </form>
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
