<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$lang = "ar";
if (isset($_COOKIE['lang']) && $_COOKIE['lang'] == "en") {
    $lang = "en";
}

$dir = ($lang == "ar") ? "rtl" : "ltr";

$t = require __DIR__ . "/../lang/" . $lang . ".php";
?>
