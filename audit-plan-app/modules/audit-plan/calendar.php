<?php
/**
 * 심사계획 캘린더 뷰
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/functions.php';

$pageTitle = '심사계획 - ' . APP_NAME;

// 현재 년월 설정
$year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');
$month = isset($_GET['month']) ? (int)$_GET['month'] : date('m');

// 월 범위 확인
if ($month < 1) { $month = 12; $year--; }
elseif ($month > 12) { $month = 1; $year++; }

// 이전/다음 월 계산
$prevMonth = $month - 1; $prevYear = $year;
if ($prevMonth < 1) { $prevMonth = 12; $prevYear--; }
$nextMonth = $month + 1; $nextYear = $year;
if ($nextMonth > 12) { $nextMonth = 1; $nextYear++; }

// 해당 월의 일수와 첫날 요일
$daysInMonth = getDaysInMonth($year, $month);
$firstDayOfWeek = getFirstDayOfMonth($year, $month);

// 샘플 심사계획 데이터
$samplePlans = [
    1 => [
        ['company' => '(주)부영섬유', 'auditor' => '임태승', 'type' => 'surveillance', 'standard' => 'QMS/2015'],
        ['company' => '(주)진코스텍', 'auditor' => '최이영', 'type' => 'surveillance', 'standard' => 'COSM'],
        ['company' => '바오스', 'auditor' => '김용도', 'type' => 'surveillance', 'standard' => 'EnMS'],
    ],
    2 => [
        ['company' => '베스트원㈜', 'auditor' => '이우평', 'type' => 'renewal', 'standard' => 'QMS/2015'],
        ['company' => '한국장애인고용산업㈜', 'auditor' => '윤재덕', 'type' => 'initial', 'standard' => 'OHS/2018'],
    ],
    3 => [
        ['company' => '㈜가람테크', 'auditor' => '김주식', 'type' => 'surveillance', 'standard' => 'QMS/2015'],
        ['company' => '㈜명성리프레쉬', 'auditor' => '최복련', 'type' => 'initial', 'standard' => 'FSMS'],
    ],
    4 => [
        ['company' => '㈜한남하이텍', 'auditor' => '공원주', 'type' => 'surveillance', 'standard' => 'ABMS'],
    ],
    5 => [
        ['company' => '한일산업', 'auditor' => '손판도', 'type' => 'transfer', 'standard' => 'QMS/2015'],
    ],
    8 => [
        ['company' => '한국해양교통안전공단', 'auditor' => '김재권', 'type' => 'renewal', 'standard' => 'ABMS'],
    ],
    11 => [
        ['company' => '주식회사 에스앤티시스템', 'auditor' => '이춘곤', 'type' => 'initial', 'standard' => 'ISMS'],
    ],
    19 => [
        ['company' => '㈜ 현대포스', 'auditor' => '정은표', 'type' => 'surveillance', 'standard' => 'QMS/2015'],
    ],
];

include __DIR__ . '/../../includes/header.php';
?>

<div class="layout-with-sidebar">
    <!-- 사이드바 -->
    <aside class="sidebar">
        <div class="sidebar-section">
            <div class="sidebar-title">
                <span>심사계획표</span>
            </div>
            <ul class="sidebar-menu">
                <li>
                    <a href="#">신청서</a>
                    <ul class="sidebar-submenu">
                        <li><a href="../application/list.php">신청서</a></li>
                        <li><a href="../application/audit-days.php">심사일수산정표</a></li>
                        <li><a href="../application/contract.php">계약서</a></li>
                        <li><a href="../application/decision-report.php">인증결정보고서</a></li>
                        <li><a href="../application/documents.php">공문</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#">심사계획</a>
                    <ul class="sidebar-submenu">
                        <li><a href="calendar.php" class="active">심사계획</a></li>
                        <li><a href="manage.php">심사계획관리</a></li>
                        <li><a href="monthly.php">월간일정</a></li>
                        <li><a href="expiry.php">만료일</a></li>
                    </ul>
                </li>
                <li>
                    <a href="../audit-status/list.php">심사진행여부조회</a>
                </li>
                <li>
                    <a href="#">보고서접수</a>
                    <ul class="sidebar-submenu">
                        <li><a href="../reports/list.php">보고서접수</a></li>
                        <li><a href="../reports/completed.php">검토완료</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </aside>

    <!-- 메인 컨텐츠 -->
    <div class="content-area">
        <h2 class="page-title">심사계획 (캘린더)</h2>

        <!-- 범례 -->
        <div class="legend">
            <div class="legend-item"><span class="legend-color" style="background: #e74c3c;"></span><span>최초</span></div>
            <div class="legend-item"><span class="legend-color" style="background: #95a5a6;"></span><span>사후</span></div>
            <div class="legend-item"><span class="legend-color" style="background: #27ae60;"></span><span>갱신</span></div>
            <div class="legend-item"><span class="legend-color" style="background: #9b59b6;"></span><span>전환</span></div>
        </div>

        <!-- 달력 헤더 -->
        <div class="calendar-header">
            <h3 class="calendar-title"><?php echo $year; ?>년 <?php echo $month; ?>월</h3>
            <div class="calendar-nav">
                <a href="?year=<?php echo $prevYear; ?>&month=<?php echo $prevMonth; ?>">&larr; 이전</a>
                <a href="?year=<?php echo date('Y'); ?>&month=<?php echo date('m'); ?>">오늘</a>
                <a href="?year=<?php echo $nextYear; ?>&month=<?php echo $nextMonth; ?>">다음 &rarr;</a>
            </div>
        </div>

        <!-- 월 탭 -->
        <div class="month-tabs">
            <?php for ($m = 1; $m <= 12; $m++): ?>
                <a href="?year=<?php echo $year; ?>&month=<?php echo $m; ?>"
                   class="<?php echo $m == $month ? 'active' : ''; ?>"><?php echo $m; ?>월</a>
            <?php endfor; ?>
        </div>

        <!-- 캘린더 테이블 -->
        <table class="calendar-table">
            <thead>
                <tr>
                    <th style="color: #e74c3c;">일</th>
                    <th>월</th>
                    <th>화</th>
                    <th>수</th>
                    <th>목</th>
                    <th>금</th>
                    <th style="color: #3498db;">토</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $dayCount = 1;
                $totalCells = $firstDayOfWeek + $daysInMonth;
                $rows = ceil($totalCells / 7);

                for ($row = 0; $row < $rows; $row++):
                ?>
                <tr>
                    <?php for ($col = 0; $col < 7; $col++):
                        $cellIndex = $row * 7 + $col;
                        $isValidDay = ($cellIndex >= $firstDayOfWeek && $dayCount <= $daysInMonth);
                        $currentDay = $isValidDay ? $dayCount : 0;

                        $dayClass = '';
                        if ($col == 0) $dayClass = 'sunday';
                        elseif ($col == 6) $dayClass = 'saturday';

                        // 오늘 표시
                        $isToday = ($year == date('Y') && $month == date('m') && $currentDay == date('d'));
                    ?>
                    <td class="<?php echo $dayClass; ?>" style="<?php echo $isToday ? 'background: #fff3cd;' : ''; ?>">
                        <?php if ($isValidDay): ?>
                        <div class="calendar-day">
                            <div class="calendar-day-header">
                                <span class="day-number"><?php echo $currentDay; ?></span>
                                <span class="day-name"><?php echo getDayNameKorean($col); ?></span>
                            </div>
                            <?php if (isset($samplePlans[$currentDay])):
                                foreach ($samplePlans[$currentDay] as $plan):
                                    $typeColor = getAuditTypeColor($plan['type']);
                            ?>
                            <div class="audit-item type-<?php echo $plan['type']; ?>" onclick="showDetail(<?php echo $currentDay; ?>)">
                                <div class="audit-company"><?php echo h($plan['company']); ?></div>
                                <div class="audit-auditor"><?php echo h($plan['auditor']); ?></div>
                                <div class="audit-info"><?php echo h($plan['standard']); ?></div>
                            </div>
                            <?php endforeach; endif; ?>
                        </div>
                        <?php
                            $dayCount++;
                        endif;
                        ?>
                    </td>
                    <?php endfor; ?>
                </tr>
                <?php endfor; ?>
            </tbody>
        </table>

        <!-- 액션 버튼 -->
        <div style="margin-top: 20px; text-align: right;">
            <a href="create.php" class="btn btn-primary">+ 새 심사계획</a>
            <a href="manage.php" class="btn btn-success">심사계획 관리</a>
        </div>

    </div>
</div>

<script>
function showDetail(day) {
    alert('<?php echo $year; ?>년 <?php echo $month; ?>월 ' + day + '일 심사 상세정보');
    // TODO: 모달 또는 상세 페이지로 이동
}
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
