<?php
/**
 * 메인 페이지 - 심사계획표
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = '심사계획표 - ' . APP_NAME;

// 현재 년월 설정
$year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');
$month = isset($_GET['month']) ? (int)$_GET['month'] : date('m');

// 월 범위 확인
if ($month < 1) {
    $month = 12;
    $year--;
} elseif ($month > 12) {
    $month = 1;
    $year++;
}

// 이전/다음 월 계산
$prevMonth = $month - 1;
$prevYear = $year;
if ($prevMonth < 1) {
    $prevMonth = 12;
    $prevYear--;
}

$nextMonth = $month + 1;
$nextYear = $year;
if ($nextMonth > 12) {
    $nextMonth = 1;
    $nextYear++;
}

// 해당 월의 일수와 첫날 요일
$daysInMonth = getDaysInMonth($year, $month);
$firstDayOfWeek = getFirstDayOfMonth($year, $month);

// 심사계획 데이터 조회 (샘플 데이터)
$auditPlans = [];
// TODO: 실제 데이터베이스 연결 후 getAuditPlansForMonth($year, $month) 사용

// 샘플 데이터 생성
$sampleData = [
    ['day' => 1, 'company' => '(주)부영섬유', 'auditor' => '임태승', 'type' => 'surveillance', 'detail' => '사후(2차)', 'stage' => 'Stage 2', 'standard' => 'QMS/2015', 'body' => 'IPNS(임태승)'],
    ['day' => 1, 'company' => '(주)진코스텍', 'auditor' => '최이영', 'type' => 'surveillance', 'detail' => '사후(2차)', 'stage' => 'Stage 2', 'standard' => 'COSM', 'body' => '위드시스템(최이영)'],
    ['day' => 1, 'company' => '㈜그린나래', 'auditor' => '이정은', 'type' => 'surveillance', 'detail' => '사후(2차)', 'stage' => 'Stage 2', 'standard' => 'OHS/2018', 'body' => '한국경영표준원(이정은)'],
    ['day' => 1, 'company' => '바오스', 'auditor' => '김용도', 'auditor2' => '김재권', 'type' => 'surveillance', 'detail' => '사후(1차)', 'stage' => 'Stage 2', 'standard' => 'EnMS', 'body' => '개인회사(김주식)'],
    ['day' => 2, 'company' => '(주)부영섬유', 'auditor' => '임태승', 'type' => 'surveillance', 'detail' => '사후(2차)', 'stage' => 'Stage 2', 'standard' => 'QMS/2015', 'body' => 'IPNS(임태승)'],
    ['day' => 2, 'company' => '베스트원㈜', 'auditor' => '이우평', 'type' => 'renewal', 'detail' => '갱신', 'stage' => 'Stage 2', 'standard' => 'QMS/2015', 'body' => '뉴지엠씨(이우평)'],
    ['day' => 2, 'company' => '한국장애인고용산업㈜', 'auditor' => '윤재덕', 'type' => 'initial', 'detail' => '최초', 'stage' => 'Stage 2', 'standard' => 'OHS/2018', 'body' => '개인회사(윤재덕)'],
    ['day' => 3, 'company' => '㈜가람테크', 'auditor' => '김주식', 'auditor2' => '강정민', 'type' => 'surveillance', 'detail' => '사후(2차)', 'stage' => 'Stage 2', 'standard' => 'QMS/2015', 'body' => '개인회사(김주식)'],
    ['day' => 3, 'company' => '㈜명성리프레쉬', 'auditor' => '최복련', 'type' => 'initial', 'detail' => '최초', 'stage' => 'Stage 1', 'standard' => 'FSMS', 'body' => '(주)비전경영기술원(이경수)'],
    ['day' => 4, 'company' => '㈜한남하이텍', 'auditor' => '공원주', 'auditor2' => '김재권', 'type' => 'surveillance', 'detail' => '사후(2차)', 'stage' => 'Stage 2', 'standard' => 'ABMS', 'body' => '자체(IGC)'],
    ['day' => 5, 'company' => '한일산업', 'auditor' => '손판도', 'type' => 'transfer', 'detail' => '전환갱신', 'stage' => 'Stage 1', 'standard' => 'QMS/2015', 'body' => '한국산업기술표준인증원(유진영)'],
    ['day' => 8, 'company' => '한국해양교통안전공단', 'auditor' => '김재권', 'auditor2' => '김용도', 'auditor3' => '공원주', 'auditor4' => '장성수', 'type' => 'renewal', 'detail' => '갱신', 'stage' => 'Stage 2', 'standard' => 'ABMS', 'body' => '제로투원파트너스(최보라)'],
    ['day' => 11, 'company' => '주식회사 에스앤티시스템', 'auditor' => '이춘곤', 'auditor2' => '장성수', 'type' => 'initial', 'detail' => '최초', 'stage' => 'Stage 2', 'standard' => 'ISMS', 'body' => '강소혁신진흥협회(현지훈)'],
    ['day' => 19, 'company' => '㈜ 현대포스', 'auditor' => '정은표', 'type' => 'surveillance', 'detail' => '사후(1차)', 'stage' => 'Stage 2', 'standard' => 'QMS/2015', 'body' => '강소혁신진흥협회(현지훈)'],
];

// 날짜별로 그룹화
$plansByDay = [];
foreach ($sampleData as $plan) {
    $day = $plan['day'];
    if (!isset($plansByDay[$day])) {
        $plansByDay[$day] = [];
    }
    $plansByDay[$day][] = $plan;
}

// 통계 계산
$stats = [
    'IA' => 13,  // 최초심사
    'RA' => 15,  // 갱신심사
    'SA' => 17,  // 사후심사
    'TR' => 1,   // 전환심사
    'total' => 46
];

include __DIR__ . '/includes/header.php';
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
                        <li><a href="modules/application/list.php">신청서</a></li>
                        <li><a href="modules/application/audit-days.php">심사일수산정표</a></li>
                        <li><a href="modules/application/contract.php">계약서</a></li>
                        <li><a href="modules/application/decision-report.php">인증결정보고서</a></li>
                        <li><a href="modules/application/documents.php">공문</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#">심사계획</a>
                    <ul class="sidebar-submenu">
                        <li><a href="modules/audit-plan/calendar.php" class="active">심사계획</a></li>
                        <li><a href="modules/audit-plan/manage.php">심사계획관리</a></li>
                        <li><a href="modules/audit-plan/monthly.php">월간일정</a></li>
                        <li><a href="modules/audit-plan/expiry.php">만료일</a></li>
                    </ul>
                </li>
                <li>
                    <a href="modules/audit-status/list.php">심사진행여부조회</a>
                </li>
                <li>
                    <a href="#">보고서접수</a>
                    <ul class="sidebar-submenu">
                        <li><a href="modules/reports/list.php">보고서접수</a></li>
                        <li><a href="modules/reports/completed.php">검토완료</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </aside>

    <!-- 메인 컨텐츠 -->
    <div class="content-area">
        <h2 class="page-title">심사계획</h2>

        <!-- 검색 영역 -->
        <div class="search-box">
            <div class="search-box-header">검색</div>
            <form method="GET" action="">
                <div class="search-row">
                    <span>[IA] <?php echo $stats['IA']; ?>, [RA] <?php echo $stats['RA']; ?>, [SA] <?php echo $stats['SA']; ?>, [TR] <?php echo $stats['TR']; ?> / 전체<?php echo $stats['total']; ?></span>
                </div>
                <div class="search-row">
                    <select name="company_type">
                        <option value="">업체명</option>
                    </select>
                    <input type="text" name="company_name" placeholder="">
                    <button type="submit" class="btn btn-search">검색</button>
                </div>
                <div class="search-row">
                    <select name="salesperson">
                        <option value="">영업자</option>
                    </select>
                    <select name="country">
                        <option value="">국가검색</option>
                        <option value="KR">한국</option>
                    </select>
                    <select name="standard">
                        <option value="">규격검색</option>
                        <option value="QMS/2015">QMS/2015</option>
                        <option value="EMS/2015">EMS/2015</option>
                        <option value="OHS/2018">OHS/2018</option>
                        <option value="FSMS">FSMS</option>
                        <option value="ISMS">ISMS</option>
                    </select>
                </div>
                <div class="search-row">
                    <select name="search_type">
                        <option value="">구분</option>
                    </select>
                    <select name="scheme">
                        <option value="">Scheme검색</option>
                    </select>
                    <span>/ 해당인원:</span>
                    <input type="text" name="auditor_count" size="5">
                    <span>~</span>
                    <button type="submit" class="btn btn-search">검색</button>
                </div>
                <div class="search-row">
                    <label><input type="checkbox" name="auditor_search" checked> 심사원검색</label>
                    <select name="auditor">
                        <option value="">선택</option>
                    </select>
                    <button type="button" class="btn">조회</button>
                    <span>/</span>
                    <a href="?year=<?php echo $year; ?>&month=<?php echo $month; ?>">전체</a>
                </div>
                <div class="search-row">
                    <span>엑셀변환 / 심사불가조회</span>
                </div>
            </form>
        </div>

        <!-- 범례 -->
        <div class="legend">
            <div class="legend-item">
                <span class="legend-color" style="background: #e74c3c;"></span>
                <span>최초</span>
            </div>
            <div class="legend-item">
                <span class="legend-color" style="background: #95a5a6;"></span>
                <span>사후</span>
            </div>
            <div class="legend-item">
                <span class="legend-color" style="background: #27ae60;"></span>
                <span>갱신</span>
            </div>
            <div class="legend-item">
                <span class="legend-color" style="background: #9b59b6;"></span>
                <span>전환</span>
            </div>
            <div class="legend-item">
                <span class="legend-color" style="background: #fff; border: 1px solid #ddd;"></span>
                <span>기타</span>
            </div>
            <span style="margin-left: 30px;"></span>
            <div class="legend-item">
                <span class="legend-color" style="background: #f1c40f;"></span>
                <span>보고서제출</span>
            </div>
            <div class="legend-item">
                <span class="legend-color" style="background: #e67e22;"></span>
                <span>검토중</span>
            </div>
            <div class="legend-item">
                <span class="legend-color" style="background: #e91e63;"></span>
                <span>보고서 승인</span>
            </div>
            <div class="legend-item">
                <span class="legend-color" style="background: #fff; border: 1px solid #ddd;"></span>
                <span>보고서 미제출</span>
            </div>
        </div>

        <!-- 달력 헤더 -->
        <div class="calendar-header">
            <h3 class="calendar-title"><?php echo $year; ?>년 <?php echo $month; ?>월</h3>
            <div class="calendar-nav">
                <a href="?year=<?php echo $prevYear; ?>&month=<?php echo $prevMonth; ?>">&larr; 이전해</a>
                <a href="?year=<?php echo $prevYear; ?>&month=<?php echo $prevMonth; ?>">&larr; 이전달</a>
                <input type="date" value="<?php echo $year; ?>-<?php echo str_pad($month, 2, '0', STR_PAD_LEFT); ?>-01"
                       onchange="location.href='?year='+this.value.substr(0,4)+'&month='+parseInt(this.value.substr(5,2))">
                <a href="?year=<?php echo date('Y'); ?>&month=<?php echo date('m'); ?>">이동</a>
                <a href="?year=<?php echo date('Y'); ?>&month=<?php echo date('m'); ?>">이번달</a>
                <a href="?year=<?php echo $nextYear; ?>&month=<?php echo $nextMonth; ?>">다음달 &rarr;</a>
                <a href="?year=<?php echo $nextYear; ?>&month=<?php echo $nextMonth; ?>">다음해 &rarr;</a>
            </div>
        </div>

        <!-- 월 탭 -->
        <div class="month-tabs">
            <?php for ($m = 1; $m <= 12; $m++): ?>
                <a href="?year=<?php echo $year; ?>&month=<?php echo $m; ?>"
                   class="<?php echo $m == $month ? 'active' : ''; ?>">
                    <?php echo $m; ?>월
                </a>
            <?php endfor; ?>
        </div>

        <!-- 심사 일정 테이블 -->
        <table class="audit-list-table">
            <thead>
                <tr>
                    <th style="width: 30px;"></th>
                    <th style="width: 50px;">날짜</th>
                    <th>업체명</th>
                    <th style="width: 80px;">심사원</th>
                    <th style="width: 80px;"></th>
                    <th style="width: 80px;"></th>
                    <th style="width: 50px;">구분</th>
                    <th style="width: 60px;">Stage</th>
                    <th style="width: 70px;">심사종류</th>
                    <th style="width: 80px;">규격</th>
                    <th>인증기관</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $currentDay = 0;
                foreach ($sampleData as $plan):
                    $typeClass = 'type-' . $plan['type'];
                    $dayOfWeek = date('w', strtotime("$year-$month-" . str_pad($plan['day'], 2, '0', STR_PAD_LEFT)));
                    $dayName = getDayNameKorean($dayOfWeek);
                ?>
                <tr>
                    <td><input type="checkbox"></td>
                    <td>
                        <?php if ($currentDay != $plan['day']): ?>
                            <?php echo $plan['day']; ?>(<?php echo $dayName; ?>)
                            <?php $currentDay = $plan['day']; ?>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span style="border-left: 3px solid <?php echo getAuditTypeColor($plan['type']); ?>; padding-left: 5px;">
                            <?php echo h($plan['company']); ?>
                        </span>
                    </td>
                    <td style="color: #e91e63;"><?php echo h($plan['auditor']); ?></td>
                    <td style="color: #e91e63;"><?php echo h($plan['auditor2'] ?? ''); ?></td>
                    <td style="color: #e91e63;"><?php echo h($plan['auditor3'] ?? ''); ?></td>
                    <td><?php echo h($plan['stage'] == 'Stage 1' ? 'SA-1' : 'SA-2'); ?></td>
                    <td><?php echo h($plan['stage']); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $plan['type']; ?>">
                            <?php echo h($plan['detail']); ?>
                        </span>
                    </td>
                    <td><?php echo h($plan['standard']); ?></td>
                    <td><a href="#" style="color: #3498db;"><?php echo h($plan['body']); ?></a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
