<?php
require "config/db.php";
require "includes/lang_init.php";

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($full_name == "" || $email == "" || $password == "") {
        $error = $t['fill_required'];
    } elseif (strlen($password) < 6) {
        $error = $t['password_short'];
    } elseif ($password != $confirm_password) {
        $error = $t['password_mismatch'];
    } else {
        $check_sql = "SELECT id FROM users WHERE email = '$email'";
        $check_res = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_res) > 0) {
            $error = $t['email_exists'];
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert_sql = "INSERT INTO users (full_name, email, phone, password_hash, role) VALUES ('$full_name', '$email', '$phone', '$hash', 'user')";
            if (mysqli_query($conn, $insert_sql)) {
                $_SESSION['user_id'] = mysqli_insert_id($conn);
                $_SESSION['email'] = $email;
                $_SESSION['role'] = "user";
                header("Location: index.php");
                exit();
            }
        }
    }
}

$page_title = $t['register'];
require "includes/header.php";
$logo_file = ($lang == "ar") ? "ar-logo.png" : "en-logo.png";
?>

<div class="auth-wrap">
    <div class="panel glass">
        <div class="auth-logo-wrap">
            <img src="assets/images/<?php echo $logo_file; ?>" alt="<?php echo $t['site_name']; ?>" class="auth-logo">
        </div>
        <h1 class="page-title auth-title"><?php echo $t['register']; ?></h1>

        <?php if ($error != "") { ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST" action="register.php">
            <div class="form-group">
                <label class="form-label" for="full_name"><?php echo $t['full_name']; ?></label>
                <input class="input" type="text" id="full_name" name="full_name" value="<?php echo isset($_POST['full_name']) ? $_POST['full_name'] : ''; ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="email"><?php echo $t['email']; ?></label>
                <input class="input" type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="phone"><?php echo $t['phone']; ?></label>
                <input class="input" type="text" id="phone" name="phone" value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="password"><?php echo $t['password']; ?></label>
                <input class="input" type="password" id="password" name="password" minlength="6" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="confirm_password"><?php echo $t['confirm_password']; ?></label>
                <input class="input" type="password" id="confirm_password" name="confirm_password" minlength="6" required>
            </div>

            <button type="submit" class="btn btn-primary btn-full"><?php echo $t['create_account']; ?></button>
        </form>

        <p class="auth-footer">
            <?php echo $t['have_account']; ?> <a href="login.php"><?php echo $t['login']; ?></a>
        </p>
    </div>
</div>

<?php
require "includes/footer.php";
mysqli_close($conn);
?>
