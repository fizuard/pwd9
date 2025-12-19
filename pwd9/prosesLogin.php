<?php
session_start();
require_once "class/user.php";

$user = new User();

$username = $_POST['username'];
$password = $_POST['password'];

$data = $user->login($username, $password);

if ($data) {
    $_SESSION['username'] = $data['username'];
    $_SESSION['level']    = $data['level'];

    if ($data['level'] == 0) {
        header("Location: halamanAdmin.php");
    } else {
        header("Location: halamanUser.php");
    }
} else {
    echo "Login Gagal";
}