<?php
require "config/db.php";
require "includes/auth_check.php";
require "includes/lang_init.php";

$cat_result = mysqli_query($conn, "SELECT id, name_ar, name_en FROM categories ORDER BY id ASC");
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $category_id = (int)$_POST['category_id'];
    $city = mysqli_real_escape_string($conn, trim($_POST['city']));
    $contact = mysqli_real_escape_string($conn, trim($_POST['contact_info']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $user_id = (int)$_SESSION['user_id'];

    if ($title == "" || $category_id <= 0 || $description == "") {
        $error = $t['fill_required'];
    } else {
        $sql = "INSERT INTO requests (user_id, category_id, title, description, city, contact_info)
                VALUES ($user_id, $category_id, '$title', '$description', '$city', '$contact')";
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php");
            exit();
        }
    }
}

$page_title = $t['add_request'];
require "includes/header.php";
?>

<div class="form-wrap">
    <div class="panel glass">
        <h1 class="page-title" style="margin-bottom: 18px;"><?php echo $t['add_request']; ?></h1>

        <?php if ($error != "") { ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST" action="add_request.php">
            <div class="form-group">
                <label class="form-label" for="title"><?php echo $t['request_title']; ?></label>
                <input class="input" type="text" id="title" name="title" maxlength="180" value="<?php echo isset($_POST['title']) ? $_POST['title'] : ''; ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="category_id"><?php echo $t['category']; ?></label>
                <select class="select" id="category_id" name="category_id" required>
                    <?php while ($cat = mysqli_fetch_assoc($cat_result)) { ?>
                        <option value="<?php echo $cat['id']; ?>" <?php if (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) { echo "selected"; } ?>>
                            <?php echo ($lang == "ar") ? $cat['name_ar'] : $cat['name_en']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="city"><?php echo $t['request_city']; ?></label>
                <input class="input" type="text" id="city" name="city" maxlength="100" value="<?php echo isset($_POST['city']) ? $_POST['city'] : ''; ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="contact_info"><?php echo $t['request_contact']; ?></label>
                <input class="input" type="text" id="contact_info" name="contact_info" maxlength="150" value="<?php echo isset($_POST['contact_info']) ? $_POST['contact_info'] : ''; ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="description"><?php echo $t['request_desc']; ?></label>
                <textarea class="textarea" id="description" name="description" required><?php echo isset($_POST['description']) ? $_POST['description'] : ''; ?></textarea>
            </div>

            <div class="form-actions-end">
                <a href="index.php" class="btn btn-outline"><?php echo $t['back_home']; ?></a>
                <button type="submit" class="btn btn-primary"><?php echo $t['publish_now']; ?></button>
            </div>
        </form>
    </div>
</div>

<?php
require "includes/footer.php";
mysqli_close($conn);
?>
