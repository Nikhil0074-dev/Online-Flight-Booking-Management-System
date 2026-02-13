<?php
// Logout script
require_once 'config/db.php';

// Destroy session
session_destroy();

// Redirect to login page
redirect('../frontend/login.html');
?>
