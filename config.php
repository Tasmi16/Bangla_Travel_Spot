<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Dhaka');
define('BASE_URL', '/Test_Bangla-Travel-Spot');
