<?php
session_start();

$_SESSION = [];

session_destroy();

header("Location: /bsdc-to-do-list/auth/login.php");
exit();

?>