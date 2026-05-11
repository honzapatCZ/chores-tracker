<?php
require_once '/var/www/vendor/autoload.php';

use App\Core\Database;

$db = Database::getInstance();
echo "Database connected\n";

$result = $db->fetch('SELECT * FROM users LIMIT 1');
echo "Result: ";
print_r($result);