<?php
/**
 * Database Configuration
 * Access Phone & Communication
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'stage');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Site constants
define('SITE_NAME', 'Access Phone & Communication');
define('SITE_URL', 'http://localhost/stage');
define('SITE_ROOT', dirname(__DIR__));

/**
 * PDO Database Connection
 */
function getDB() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;padding:40px;text-align:center;">
                <h2 style="color:#e74c3c;">Erreur de connexion à la base de données</h2>
                <p>Veuillez vérifier votre configuration dans <code>config/database.php</code></p>
                <p style="color:#888;">' . $e->getMessage() . '</p>
            </div>');
        }
    }
    
    return $pdo;
}
