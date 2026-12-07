<?php

class Database {
    private static $conn = null;

    public static function getConnection() {
        if (self::$conn === null) {
            $envPath = __DIR__ . '/../.env';
            $env = file_exists($envPath) ? parse_ini_file($envPath) : [];

            $host = $env['DB_HOST'] ?? getenv('DB_HOST') ?: '127.0.0.1';
            $port = $env['DB_PORT'] ?? getenv('DB_PORT') ?: '3306';
            $db_name = $env['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: 'hrms_backend';
            $username = $env['DB_USERNAME'] ?? getenv('DB_USERNAME') ?: 'root';
            $password = $env['DB_PASSWORD'] ?? getenv('DB_PASSWORD') ?: '';

            try {
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                ];
                if (file_exists('/etc/ssl/certs/ca-certificates.crt') && strpos($host, 'tidbcloud.com') !== false) {
                    $options[PDO::MYSQL_ATTR_SSL_CA] = '/etc/ssl/certs/ca-certificates.crt';
                }

                self::$conn = new PDO("mysql:host=" . $host . ";port=" . $port . ";dbname=" . $db_name, $username, $password, $options);
                self::$conn->exec("set names utf8");
            } catch(PDOException $exception) {
                http_response_code(500);
                echo json_encode(["error" => "Connection error: " . $exception->getMessage()]);
                exit;
            }
        }
        return self::$conn;
    }
}