<?php
/**
 * 심사진행여부조회
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/functions.php';

$pageTitle = '심사진행여부조회 - ' . APP_NAME;

// 샘플 데이터
$audits = [
    ['id' => 1, 'company' => '(주)부영섬유', 'standard' => 'QMS/2015', 'type' => '사후(2차)', 'audit_date' => '2025-12-01', 'auditor' => '임태승', 'stage' => 'Stage 2', 'progress' => 'completed', 'report' => 'approved'],
    ['id' => 2, 'company' => '(주)진코스텍', 'standard' => 'COSM', 'type' => '사후(2차)', 'audit_date' => '2025-12-01', 'auditor' => '최이영', 'stage' => 'Stage 2', 'progress' => 'completed', 'report' => 'under_review'],
    ['id' => 3, 'company' => '㈜그린나래', 'standard' => 'OHS/2018', 'type' => '사후(2차)', 'audit_date' => '2025-12-01', 'auditor' => '이정은', 'stage' => 'Stage 2', 'progress' => 'completed', 'report' => 'submitted'],
    ['id' => 4, 'company' => '바오스', 'standard' => 'EnMS', 'type' => '사후(1차)', 'audit_date' => '2025-12-01', 'auditor' => '김용도', 'stage' => 'Stage 2', 'progress' => 'in_progress', 'report' => 'not_submitted'],
    ['id' => 5, 'company' => '베스트원㈜', 'standard' => 'QMS/2015', 'type' => '갱신', 'audit_date' => '2025-12-02', 'auditor' => '이우평', 'stage' => 'Stage 2', 'progress' => 'completed', 'report' => 'approved'],
    ['id' => 6, 'company' => '한국장애인고용산업㈜', 'standard' => 'OHS/2018', 'type' => '최초', 'audit_date' => '2025-12-02', 'auditor' => '윤재덕', 'stage' => 'Stage 2', 'progress' => 'scheduled', 'report' => 'not_submitted'],
    ['id' => 7, 'company' => '㈜명성리프레쉬', 'standard' => 'FSMS', 'type' => '최초', 'audit_date' => '2025-12-03', 'auditor' => '최복련', 'stage' => 'Stage 1', 'progress' => 'scheduled', 'report' => 'not_submitted'],
    ['id' => 8, 'company' => '한국해양교통안전공단', 'standard' => 'ABMS', 'type' => '갱신', 'audit_date' => '2025-12-08', 'auditor' => '김재권', 'stage' => 'Stage 2', 'progress' => 'scheduled', 'report' => 'not_submitted'],
];

$progressLabels = [
    'scheduled' => '예정',
    'in_progress' => '진행중',
    'completed' => '완료',
    'cancelled' => '취소'
];

$progressColors = [
    'scheduled' => '#3498db',
    'in_progress' => '#f1c40f',
    'completed' => '#27ae60',
    'cancelled' => '#e74c3c'
];

$reportLabels = [
    'not_submitted' => '미제출',
    'submitted' => '제출됨',
    'under_review' => '검토중',
    'approved' => '승인됨'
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
                        <li><a href="../audit-plan/calendar.php">심사계획</a></li>
                        <li><a href="../audit-plan/manage.php">심사계획관리</a></li>
                        <li><a href="../audit-plan/monthly.php">월간일정</a></li>
                        <li><a href="../audit-plan/expiry.php">만료일</a></li>
                    </ul>
                </li>
                <li>
                    <a href="list.php" class="active">심사진행여부조회</a>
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
        <h2 class="page-title">심사진행여부조회</h2>

        <!-- 통계 -->
        <div class="stats-row">
            <div class="stat-item">
                <span class="legend-color" style="background: #3498db; width: 12px; height: 12px;"></span>
                <span>예정: <?php echo count(array_filter($audits, fn($a) => $a['progress'] == 'scheduled')); ?>건</span>
            </div>
            <div class="stat-item">
                <span class="legend-color" style="background: #f1c40f; width: 12px; height: 12px;"></span>
                <span>진행중: <?php echo count(array_filter($audits, fn($a) => $a['progress'] == 'in_progress')); ?>건</span>
            </div>
            <div class="stat-item">
                <span class="legend-color" style="background: #27ae60; width: 12px; height: 12px;"></span>
                <span>완료: <?php echo count(array_filter($audits, fn($a) => $a['progress'] == 'completed')); ?>건</span>
            </div>
        </div>

        <!-- 검색 영역 -->
        <div class="search-box">
            <div class="search-box-header">검색</div>
            <form method="GET" action="">
                <div class="search-row">
                    <select name="search_type">
                        <option value="company">업체명</option>
                        <option value="auditor">심사원</option>
                    </select>
                    <input type="text" name="keyword" placeholder="검색어 입력">
                    <select name="standard">
                        <option value="">규격 전체</option>
                        <option value="QMS/2015">QMS/2015</option>
                        <option value="EMS/2015">EMS/2015</option>
                        <option value="OHS/2018">OHS/2018</option>
                        <option value="FSMS">FSMS</option>
                        <option value="ISMS">ISMS</option>
                    </select>
                    <select name="progress">
                        <option value="">진행상태 전체</option>
                        <option value="scheduled">예정</option>
                        <option value="in_progress">진행중</option>
                        <option value="completed">완료</option>
                    </select>
                    <button type="submit" class="btn btn-search">검색</button>
                </div>
                <div class="search-row">
                    <label>심사기간:</label>
                    <input type="date" name="date_from">
                    <span>~</span>
                    <input type="date" name="date_to">
                </div>
            </form>
        </div>

        <!-- 심사 목록 테이블 -->
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 30px;"><input type="checkbox" id="checkAll"></th>
                    <th>업체명</th>
                    <th>인증규격</th>
                    <th>심사유형</th>
                    <th>심사일</th>
                    <th>심사원</th>
                    <th>Stage</th>
                    <th>진행상태</th>
                    <th>보고서</th>
                    <th style="width: 100px;">관리</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($audits as $audit): ?>
                <tr>
                    <td><input type="checkbox" name="ids[]" value="<?php echo $audit['id']; ?>"></td>
                    <td><?php echo h($audit['company']); ?></td>
                    <td><?php echo h($audit['standard']); ?></td>
                    <td><?php echo h($audit['type']); ?></td>
                    <td><?php echo h($audit['audit_date']); ?></td>
                    <td style="color: #e91e63;"><?php echo h($audit['auditor']); ?></td>
                    <td><?php echo h($audit['stage']); ?></td>
                    <td>
                        <span class="badge" style="background: <?php echo $progressColors[$audit['progress']]; ?>; color: white;">
                            <?php echo $progressLabels[$audit['progress']]; ?>
                        </span>
                    </td>
                    <td>
                        <?php echo $reportLabels[$audit['report']]; ?>
                    </td>
                    <td>
                        <a href="view.php?id=<?php echo $audit['id']; ?>" class="btn btn-primary" style="padding: 3px 8px; font-size: 11px;">상세</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- 페이지네이션 -->
        <div style="text-align: center; margin-top: 20px;">
            <a href="#" class="btn">&laquo; 이전</a>
            <a href="#" class="btn" style="background: #3498db; color: white;">1</a>
            <a href="#" class="btn">2</a>
            <a href="#" class="btn">3</a>
            <a href="#" class="btn">다음 &raquo;</a>
        </div>

    </div>
</div>

<script>
document.getElementById('checkAll').addEventListener('change', function() {
    var checkboxes = document.querySelectorAll('input[name="ids[]"]');
    checkboxes.forEach(function(checkbox) {
        checkbox.checked = this.checked;
    }, this);
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
