<?php
session_start();

function redirect_if_authenticated($dot_path) {
    if ( isset( $_SESSION[ 'user_id' ] ) ) {
        header( 'Location:  ' . $dot_path . 'profile/dashboard.php' );
        exit();
    } 
}
function redirect_if_not_authenticated($dot_path) {
    if ( !isset( $_SESSION[ 'user_id' ] ) ) {
        header( 'Location:  ' . $dot_path . 'auth/login.php' );
        exit();
    } 
}
?>