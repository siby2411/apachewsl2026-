<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    if ($user === 'admin' && $pass === 'admin123') {
        $_SESSION['user'] = $user;
        header("Location: chambres/liste.php");
        exit;
    } else {
        $error = "Identifiants invalides";
    }
}
?>
