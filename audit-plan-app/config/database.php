<?php
/**
 * 데이터베이스 설정
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'audit_plan_db');
define('DB_USER', 'root');
define('DB_PASS', ''); // 실제 환경에서 변경 필요

class Database {
    private static $instance = null;
    private $conn;

    private function __construct() {
        try {
            $this->conn = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            die("데이터베이스 연결 실패: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }

    // 클론 방지
    private function __clone() {}
}

// 편의 함수
function db() {
    return Database::getInstance()->getConnection();
}
?>
