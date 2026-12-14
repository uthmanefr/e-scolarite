<?php
require_once __DIR__ . '/includes/bootstrap.php';

$wasAdmin = current_admin() !== null;
logout();

redirect($wasAdmin ? '/admin/login.php' : '/');
