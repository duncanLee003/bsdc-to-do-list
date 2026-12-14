<?php

session_start();

if(!isset($_SESSION['user_ID'])) {
    header("Location: /bsdc-to-do-list/auth/login.php");
    exit();
}

?>