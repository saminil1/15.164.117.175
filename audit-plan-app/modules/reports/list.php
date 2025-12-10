<?php
/**
 * 보고서 접수 목록
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/functions.php';

$pageTitle = '보고서접수 - ' . APP_NAME;

// 샘플 데이터
$reports = [
    ['id' => 1, 'company' => '(주)부영섬유', 'auditor' => '임태승', 'audit_date' => '2025-12-01', 'standard' => 'QMS/2015', 'status' => 'approved', 'submitted_at' => '2025-12-02'],
    ['id' => 2, 'company' => '(주)진코스텍', 'auditor' => '최이영', 'audit_date' => '2025-12-01', 'standard' => 'COSM', 'status' => 'under_review', 'submitted_at' => '2025-12-03'],
    ['id' => 3, 'company' => '㈜그린나래', 'auditor' => '이정은', 'audit_date' => '2025-12-01', 'standard' => 'OHS/2018', 'status' => 'submitted', 'submitted_at' => '2025-12-02'],
    ['id' => 4, 'company' => '바오스', 'auditor' => '김용도', 'audit_date' => '2025-12-01', 'standard' => 'EnMS', 'status' => 'not_submitted', 'submitted_at' => null],
    ['id' => 5, 'company' => '베스트원㈜', 'auditor' => '이우평', 'audit_date' => '2025-12-02', 'standard' => 'QMS/2015', 'status' => 'approved', 'submitted_at' => '2025-12-03'],
    ['id' => 6, 'company' => '한국장애인고용산업㈜', 'auditor' => '윤재덕', 'audit_date' => '2025-12-02', 'standard' => 'OHS/2018', 'status' => 'under_review', 'submitted_at' => '2025-12-04'],
];

$statusLabels = [
    'not_submitted' => '미제출',
    'submitted' => '제출됨',
    'under_review' => '검토중',
    'approved' => '승인됨'
];

$statusColors = [
    'not_submitted' => '#e74c3c',
    'submitted' => '#f1c40f',
    'under_review' => '#e67e22',
    'approved' => '#27ae60'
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
                    <a href="../audit-status/list.php">심사진행여부조회</a>
                </li>
                <li>
                    <a href="#">보고서접수</a>
                    <ul class="sidebar-submenu">
                        <li><a href="list.php" class="active">보고서접수</a></li>
                        <li><a href="completed.php">검토완료</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </aside>

    <!-- 메인 컨텐츠 -->
    <div class="content-area">
        <h2 class="page-title">보고서접수</h2>

        <?php echo getFlashMessage(); ?>

        <!-- 통계 -->
        <div class="stats-row">
            <div class="stat-item">
                <span class="legend-color" style="background: #e74c3c; width: 12px; height: 12px;"></span>
                <span>미제출: <?php echo count(array_filter($reports, fn($r) => $r['status'] == 'not_submitted')); ?>건</span>
            </div>
            <div class="stat-item">
                <span class="legend-color" style="background: #f1c40f; width: 12px; height: 12px;"></span>
                <span>제출됨: <?php echo count(array_filter($reports, fn($r) => $r['status'] == 'submitted')); ?>건</span>
            </div>
            <div class="stat-item">
                <span class="legend-color" style="background: #e67e22; width: 12px; height: 12px;"></span>
                <span>검토중: <?php echo count(array_filter($reports, fn($r) => $r['status'] == 'under_review')); ?>건</span>
            </div>
            <div class="stat-item">
                <span class="legend-color" style="background: #27ae60; width: 12px; height: 12px;"></span>
                <span>승인됨: <?php echo count(array_filter($reports, fn($r) => $r['status'] == 'approved')); ?>건</span>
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
                    <select name="status">
                        <option value="">상태 전체</option>
                        <option value="not_submitted">미제출</option>
                        <option value="submitted">제출됨</option>
                        <option value="under_review">검토중</option>
                        <option value="approved">승인됨</option>
                    </select>
                    <input type="date" name="date_from" placeholder="시작일">
                    <span>~</span>
                    <input type="date" name="date_to" placeholder="종료일">
                    <button type="submit" class="btn btn-search">검색</button>
                </div>
            </form>
        </div>

        <!-- 보고서 목록 테이블 -->
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 30px;"><input type="checkbox" id="checkAll"></th>
                    <th>업체명</th>
                    <th>심사원</th>
                    <th>심사일</th>
                    <th>인증규격</th>
                    <th>제출일</th>
                    <th>상태</th>
                    <th style="width: 150px;">관리</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $report): ?>
                <tr>
                    <td><input type="checkbox" name="ids[]" value="<?php echo $report['id']; ?>"></td>
                    <td><?php echo h($report['company']); ?></td>
                    <td style="color: #e91e63;"><?php echo h($report['auditor']); ?></td>
                    <td><?php echo h($report['audit_date']); ?></td>
                    <td><?php echo h($report['standard']); ?></td>
                    <td><?php echo h($report['submitted_at'] ?? '-'); ?></td>
                    <td>
                        <span class="badge" style="background: <?php echo $statusColors[$report['status']]; ?>; color: white;">
                            <?php echo $statusLabels[$report['status']]; ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($report['status'] == 'not_submitted'): ?>
                            <span style="color: #95a5a6;">대기중</span>
                        <?php elseif ($report['status'] == 'submitted' || $report['status'] == 'under_review'): ?>
                            <a href="review.php?id=<?php echo $report['id']; ?>" class="btn btn-primary" style="padding: 3px 8px; font-size: 11px;">검토</a>
                            <a href="view.php?id=<?php echo $report['id']; ?>" class="btn btn-success" style="padding: 3px 8px; font-size: 11px;">보기</a>
                        <?php else: ?>
                            <a href="view.php?id=<?php echo $report['id']; ?>" class="btn btn-success" style="padding: 3px 8px; font-size: 11px;">보기</a>
                        <?php endif; ?>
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
