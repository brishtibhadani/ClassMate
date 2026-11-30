<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$roles = [
    1 => "Administration",
    2 => "Academic Staff",
    3 => "Teacher",
    4 => "Accountant",
    5 => "Staff Manager",
    6 => "Support Staff"
];

function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

function checkRole($allowedRoles) {
    checkLogin();

    if (!in_array((int)$_SESSION['role_id'], $allowedRoles)) {
        die("Access Denied!");
    }
}

?>