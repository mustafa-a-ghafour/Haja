<?php
$lang = "ar";
if (isset($_GET['lang']) && $_GET['lang'] == "en") {
    $lang = "en";
}
setcookie("lang", $lang, time() + 60 * 60 * 24 * 30, "/");

$back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : "index.php";
header("Location: " . $back);
exit();
?>
