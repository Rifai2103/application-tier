<?php
class Database {
    public static function connect() {
        try {
            return new PDO(
                "mysql:host=" . Config::$DB_HOST .
                ";dbname=" . Config::$DB_NAME .
                ";charset=" . Config::$DB_CHARSET,
                Config::$DB_USER,
                Config::$DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "DB Error: " . $e->getMessage()
            ]);
            exit;
        }
    }
}
