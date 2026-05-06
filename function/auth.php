<?php 
session_start();

function checkRole($allowedRoles) {
    if (!isset($_SESSION['role'])) {
        header("Location: index.php");
        exit();
    }

    if (!in_array($_SESSION['role'], $allowedRoles)) {
        echo "<script>alert('Anda tidak memiliki akses ke halaman ini!'); window.location='index.php';</script>";
        exit();
    }
}
?>
