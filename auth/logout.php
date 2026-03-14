<?php
include '../includes/auth_check.php';
redirect_if_not_authenticated('../');

session_destroy();
header("location: " .$_SERVER['PHP_SELF']);
exit();