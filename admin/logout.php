<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/classes/User.php';

requireLogin();

$user = new User();
$user->logout();

redirect(ADMIN_URL . '/login.php');
