<?php
require_once 'dbconfig.php';
require_once 'vendor/autoload.php';
require_once 'include/functions.php';
session_start();
// Set time zone
date_default_timezone_set('Asia/Singapore');

// Cache busting variable
$cashClear = time();



// Create the logger
// use Monolog\Logger;
// use Monolog\Handler\RotatingFileHandler;
// use Monolog\Formatter\LineFormatter;

// $logger = new Logger('my_logger');

// $logDirectory = __DIR__ . '/logs';
// if (!file_exists($logDirectory)) {
//     mkdir($logDirectory, 0775, true);
// }

// $output = "[%datetime%] %level_name%: %message%\n";
// $formatter = new LineFormatter($output);

// $handler = new RotatingFileHandler($logDirectory . '/logger.log', 0, Logger::DEBUG);
// $handler->setFormatter($formatter);
// $logger->pushHandler($handler);
// Create the logger


// Helper functions
require_once 'lms.php'; // main Class File
$allowedIps = ['127.0.0.1'];

if (in_array($_SERVER['REMOTE_ADDR'], $allowedIps) && isset($_GET['debug'])) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
}

/* Check the request IP address. */
if (in_array($_SERVER['REMOTE_ADDR'], $allowedIps)) {
    // local
    $config = $localConfig;
} else {
    //remote
    $config = $localConfig;
}

// Create a connection.

try {
    $db = new PDO('mysql:host=' . $config['host'] . ';port=' . $config['port'] . ';dbname=' . $config['dbname'], $config['username'], $config['password']);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, 1);

    try {
        // Check if tbl_sysconfig exists before querying
        $sqlCheck = "SHOW TABLES LIKE 'tbl_sysconfig'";
        $stmtCheck = $db->prepare($sqlCheck);
        $stmtCheck->execute();

        if ($stmtCheck->rowCount() > 0) {
            $sqlConfig = 'SELECT configKey,configValue FROM tbl_sysconfig';
            $stmtConfig = $db->prepare($sqlConfig);
            $stmtConfig->execute();
            $resultConfig = $stmtConfig->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($resultConfig as $config) {
                if (isset($config['configKey']) && isset($config['configValue']) && !defined($config['configKey'])) {
                    define(trim($config['configKey']), $config['configValue']);
                }
            }
        } else {
            // Define default constants if table doesn't exist
            if (!defined('G_CAPTCHA_SECRET_KEY')) {
                define('G_CAPTCHA_SECRET_KEY', 'your-recaptcha-secret-key');
            }
            if (!defined('G_CAPTCHA_SITE_KEY')) {
                define('G_CAPTCHA_SITE_KEY', 'your-recaptcha-site-key');
            }
        }
    } catch (PDOException $e) {
        // Don't exit on config table errors, just continue
        error_log("Config table error: " . $e->getMessage());
    }
} catch (PDOException $ex) {
    echo $ex->getMessage();
    $db = null;
    // $logger->error("Unable to connect to database. Please check your internet connection.");
    exit;
}
