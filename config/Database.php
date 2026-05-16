<?php

class Database
{
    
    private static string $host     = 'localhost';
    private static string $port     = '3306';
    private static string $dbname   = 'cooltime_db';
    private static string $username = 'root';       
    private static string $password = '';           
    private static string $charset  = 'utf8mb4';

    
    private static ?PDO $instance = null;

    
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                self::$host,
                self::$port,
                self::$dbname,
                self::$charset
            );

            try {
                self::$instance = new PDO($dsn, self::$username, self::$password, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
                ]);
            } catch (PDOException $e) {
                error_log('[COOLTIME DB ERROR] ' . $e->getMessage());
                if (defined('DEBUG_MODE') && DEBUG_MODE) {
                    die('<div style="font-family:sans-serif;padding:2rem;background:#fde8e8;border-left:4px solid #e53e3e;margin:2rem">
                        <strong>Erreur de connexion à la base de données :</strong><br>
                        ' . htmlspecialchars($e->getMessage()) . '<br><br>
                        <em>Vérifiez que WAMP est démarré et que la base <code>cooltime_db</code> existe.</em>
                    </div>');
                } else {
                    die('Erreur de connexion. Veuillez réessayer.');
                }
            }
        }
        return self::$instance;
    }

    
    private function __construct() {}
    private function __clone()     {}
}
