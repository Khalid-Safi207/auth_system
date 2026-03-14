<?php
include 'includes/auth_check.php';
redirect_if_authenticated('./');
redirect_if_not_authenticated('./');
