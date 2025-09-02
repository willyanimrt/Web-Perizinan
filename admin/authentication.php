<?php
session_start();
include('config/dbcon.php');

if(!isset($_SESSION['auth'])) {
    $_SESSION['message'] = "Masuk untuk mengakses Dashboard";
    header("location: ../login");
    exit(0);
} else {
    if($_SESSION['auth_role'] != "ADMIN") {
        $_SESSION['message'] = "Anda tidak terdaftar sebagai Admin";
        header("location: ../login/");
        exit(0);
    }
}
?>