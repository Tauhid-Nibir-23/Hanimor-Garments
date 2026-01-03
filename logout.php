<?php
require_once __DIR__ . '/includes/functions.php';

session_destroy();
set_flash('success', 'Logged out successfully');
redirect('index.php');
