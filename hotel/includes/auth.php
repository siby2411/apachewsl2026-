<?php
function requireLogin() {
    if (!isset($_SESSION['user'])) {
        header("Location: /hotel/login.php");
        exit;
    }
}
?>
