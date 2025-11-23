<?php
// Ensure session is started
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// Check if user is logged in
function check_login() {
    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit;
    }
}
?>
