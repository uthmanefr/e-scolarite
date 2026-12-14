<?php
require_once __DIR__ . '/../includes/bootstrap.php';

redirect(current_admin() ? '/admin/dashboard.php' : '/admin/login.php');
