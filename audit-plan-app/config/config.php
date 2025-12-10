<?php
/**
 * 애플리케이션 설정
 */

// 기본 설정
define('APP_NAME', '심사계획표');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/audit-plan-app');

// 시간대 설정
date_default_timezone_set('Asia/Seoul');

// 세션 시작
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 에러 표시 설정 (개발 환경)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 심사 유형 상수
define('AUDIT_TYPES', [
    'initial' => '최초',
    'surveillance' => '사후',
    'renewal' => '갱신',
    'transfer' => '전환',
    'other' => '기타'
]);

// 심사 유형 색상
define('AUDIT_TYPE_COLORS', [
    'initial' => '#e74c3c',      // 빨간색 - 최초
    'surveillance' => '#95a5a6', // 회색 - 사후
    'renewal' => '#27ae60',      // 초록색 - 갱신
    'transfer' => '#9b59b6',     // 보라색 - 전환
    'other' => '#ffffff'         // 흰색 - 기타
]);

// 보고서 상태
define('REPORT_STATUS', [
    'not_submitted' => '보고서 미제출',
    'submitted' => '보고서제출',
    'under_review' => '검토중',
    'approved' => '보고서 승인'
]);

// 보고서 상태 색상
define('REPORT_STATUS_COLORS', [
    'not_submitted' => '#ffffff',
    'submitted' => '#f1c40f',
    'under_review' => '#e67e22',
    'approved' => '#e91e63'
]);

// 파일 업로드 설정
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_EXTENSIONS', ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'hwp']);

// 데이터베이스 연결
require_once __DIR__ . '/database.php';
?>
