<?php
require "config/db.php";
require "includes/lang_init.php";

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = isset($_GET['banned']) ? $t['account_banned'] : "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    if ($email == "" || $password == "") {
        $error = $t['fill_required'];
    } else {
        $sql = "SELECT id, password_hash, role, is_active FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $sql);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password_hash'])) {
            if ($user['is_active'] != 1) {
                $error = $t['account_banned'];
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $email;
                $_SESSION['role'] = $user['role'];
                header("Location: index.php");
                exit();
            }
        } else {
            $error = $t['invalid_login'];
        }
    }
}

$page_title = $t['login'];
require "includes/header.php";
$logo_file = ($lang == "ar") ? "ar-logo.png" : "en-logo.png";
?>

<div class="auth-wrap">
    <div class="panel glass">
        <div class="auth-logo-wrap">
            <img src="assets/images/<?php echo $logo_file; ?>" alt="<?php echo $t['site_name']; ?>" class="auth-logo">
        </div>
        <h1 class="page-title auth-title"><?php echo $t['login']; ?></h1>

        <?php if ($error != "") { ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label class="form-label" for="email"><?php echo $t['email']; ?></label>
                <input class="input" type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="password"><?php echo $t['password']; ?></label>
                <input class="input" type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-full"><?php echo $t['login']; ?></button>
        </form>

        <p class="auth-footer">
            <?php echo $t['no_account']; ?> <a href="register.php"><?php echo $t['register']; ?></a>
        </p>
    </div>
</div>

<?php
require "includes/footer.php";
mysqli_close($conn);
?>
