<?php
// Copy config.example.php to config.php and set your private database credentials.
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('DB_NAME') ?: 'structura_db');
define('DB_USER', getenv('DB_USER') ?: 'structura_user');
define('DB_PASS', getenv('DB_PASS') ?: 'CHANGE_THIS_PASSWORD');
define('SITE_NAME', 'Structura');
define('SITE_URL', 'https://www.example.com');

define('APP_SECRET', getenv('APP_SECRET') ?: 'REPLACE_WITH_A_LONG_RANDOM_SECRET_BEFORE_DEPLOYMENT');
