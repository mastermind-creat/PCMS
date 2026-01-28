<?php
/**
 * Application Configuration
 */

// Application settings
define('APP_NAME', 'Sirembe Secondary School PCMS');
define('APP_SHORT_NAME', 'PCMS');
define('APP_VERSION', '1.0.0');

// Base URL - adjust this based on your server configuration
define('BASE_URL', 'http://localhost/PCMS/public');
define('ROOT_PATH', dirname(__DIR__));

// Timezone
date_default_timezone_set('Africa/Nairobi');

// Session settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS
define('SESSION_TIMEOUT', 1800); // 30 minutes

// Security settings
define('CSRF_TOKEN_NAME', 'csrf_token');
define('PASSWORD_MIN_LENGTH', 8);

// Pagination
define('ITEMS_PER_PAGE', 10);

// Currency
define('CURRENCY_SYMBOL', 'KES');
define('CURRENCY_CODE', 'KES');

// File upload settings
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_FILE_TYPES', ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx']);

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Roles
define('ROLE_ADMIN', 'admin');
define('ROLE_HOD', 'hod');
define('ROLE_USER', 'user');

// Request statuses
define('STATUS_PENDING', 'pending');
define('STATUS_APPROVED', 'approved');
define('STATUS_REJECTED', 'rejected');
define('STATUS_DISBURSED', 'disbursed');
