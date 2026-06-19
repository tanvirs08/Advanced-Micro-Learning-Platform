<?php
require_once __DIR__ . '/includes/functions.php';
activity('Logged out');
session_destroy();
session_start();
flash('success', 'Logged out successfully.');
redirect_to('index.php');
?>
