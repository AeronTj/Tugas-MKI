<?php
require_once 'config.php';

// Destroy session dan redirect ke login
session_destroy();
header('Location: login.php?message=logout');
exit;
?>