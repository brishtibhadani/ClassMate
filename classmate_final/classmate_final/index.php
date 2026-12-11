<?php
/**
 * ClassMate - Application Entrypoint
 */
require_once __DIR__ . '/config/auth.php';

if (isLoggedIn()) {
    redirectTo('dashboard.php');
}
redirectTo('login.php');
