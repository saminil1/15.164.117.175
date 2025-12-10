<?php
/**
 * 공통 함수 모음
 */

/**
 * 안전한 HTML 출력
 */
function h($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * 날짜 포맷팅
 */
function formatDate($date, $format = 'Y-m-d') {
    if (empty($date)) return '';
    return date($format, strtotime($date));
}

/**
 * 한국어 날짜 포맷팅
 */
function formatDateKorean($date) {
    if (empty($date)) return '';
    return date('Y년 m월 d일', strtotime($date));
}

/**
 * 심사 유형 한글명 반환
 */
function getAuditTypeName($type) {
    return AUDIT_TYPES[$type] ?? $type;
}

/**
 * 심사 유형 색상 반환
 */
function getAuditTypeColor($type) {
    return AUDIT_TYPE_COLORS[$type] ?? '#ffffff';
}

/**
 * 보고서 상태명 반환
 */
function getReportStatusName($status) {
    return REPORT_STATUS[$status] ?? $status;
}

/**
 * 월 이름 (한국어)
 */
function getMonthNameKorean($month) {
    return $month . '월';
}

/**
 * 요일 이름 (한국어)
 */
function getDayNameKorean($dayOfWeek) {
    $days = ['일', '월', '화', '수', '목', '금', '토'];
    return $days[$dayOfWeek];
}

/**
 * 해당 월의 일수 반환
 */
function getDaysInMonth($year, $month) {
    return cal_days_in_month(CAL_GREGORIAN, $month, $year);
}

/**
 * 해당 월 첫날의 요일 반환 (0=일요일)
 */
function getFirstDayOfMonth($year, $month) {
    return date('w', strtotime("$year-$month-01"));
}

/**
 * 페이지네이션 생성
 */
function pagination($currentPage, $totalPages, $baseUrl) {
    $html = '<div class="pagination">';

    if ($currentPage > 1) {
        $html .= '<a href="' . $baseUrl . '&page=' . ($currentPage - 1) . '">&laquo; 이전</a>';
    }

    for ($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++) {
        $active = $i === $currentPage ? 'active' : '';
        $html .= '<a href="' . $baseUrl . '&page=' . $i . '" class="' . $active . '">' . $i . '</a>';
    }

    if ($currentPage < $totalPages) {
        $html .= '<a href="' . $baseUrl . '&page=' . ($currentPage + 1) . '">다음 &raquo;</a>';
    }

    $html .= '</div>';
    return $html;
}

/**
 * 알림 메시지 설정
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * 알림 메시지 출력
 */
function getFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return '<div class="alert alert-' . h($flash['type']) . '">' . h($flash['message']) . '</div>';
    }
    return '';
}

/**
 * 심사계획 목록 조회 (달력용)
 */
function getAuditPlansForMonth($year, $month) {
    $startDate = "$year-$month-01";
    $endDate = date('Y-m-t', strtotime($startDate));

    $sql = "SELECT
                ap.*,
                a.audit_type,
                a.audit_type_detail,
                a.stage,
                c.name as company_name,
                cs.code as standard_code,
                aud.name as lead_auditor_name,
                cb.name as certification_body_name,
                r.review_status as report_status
            FROM audit_plans ap
            JOIN applications a ON ap.application_id = a.id
            JOIN companies c ON a.company_id = c.id
            JOIN certification_standards cs ON a.standard_id = cs.id
            LEFT JOIN auditors aud ON ap.lead_auditor_id = aud.id
            LEFT JOIN certification_bodies cb ON 1=1
            LEFT JOIN reports r ON ap.id = r.audit_plan_id
            WHERE ap.audit_date BETWEEN ? AND ?
            ORDER BY ap.audit_date, c.name";

    $stmt = db()->prepare($sql);
    $stmt->execute([$startDate, $endDate]);
    return $stmt->fetchAll();
}

/**
 * 심사원 목록 조회
 */
function getAuditors($activeOnly = true) {
    $sql = "SELECT * FROM auditors";
    if ($activeOnly) {
        $sql .= " WHERE is_active = 1";
    }
    $sql .= " ORDER BY name";

    return db()->query($sql)->fetchAll();
}

/**
 * 인증규격 목록 조회
 */
function getCertificationStandards($activeOnly = true) {
    $sql = "SELECT * FROM certification_standards";
    if ($activeOnly) {
        $sql .= " WHERE is_active = 1";
    }
    $sql .= " ORDER BY code";

    return db()->query($sql)->fetchAll();
}

/**
 * 업체 목록 조회
 */
function getCompanies() {
    return db()->query("SELECT * FROM companies ORDER BY name")->fetchAll();
}

/**
 * 인증기관 목록 조회
 */
function getCertificationBodies($activeOnly = true) {
    $sql = "SELECT * FROM certification_bodies";
    if ($activeOnly) {
        $sql .= " WHERE is_active = 1";
    }
    $sql .= " ORDER BY name";

    return db()->query($sql)->fetchAll();
}
?>
