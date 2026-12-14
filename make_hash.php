<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

echo password_hash('Admin@123', PASSWORD_BCRYPT);