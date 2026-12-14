<?php
require_once __DIR__ . '/../includes/bootstrap.php';

redirect(current_etudiant() ? '/etudiant/espace.php' : '/login.php');
