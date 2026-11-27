<?php
session_start();

$_SESSION = array();


session_destroy();

header('Location: ../join_us.php');
exit;
?>