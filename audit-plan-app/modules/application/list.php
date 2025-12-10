<?php
/**
 * 신청서 목록
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/functions.php';

$pageTitle = '신청서 - ' . APP_NAME;

// 샘플 데이터
$applications = [
    ['id' => 1, 'number' => 'APP-2025-001', 'company' => '(주)부영섬유', 'standard' => 'QMS/2015', 'type' => '사후(2차)', 'status' => 'approved', 'date' => '2025-12-01'],
    ['id' => 2, 'number' => 'APP-2025-002', 'company' => '(주)진코스텍', 'standard' => 'COSM', 'type' => '사후(2차)', 'status' => 'reviewing', 'date' => '2025-12-01'],
    ['id' => 3, 'number' => 'APP-2025-003', 'company' => '㈜그린나래', 'standard' => 'OHS/2018', 'type' => '사후(2차)', 'status' => 'submitted', 'date' => '2025-12-01'],
    ['id' => 4, 'number' => 'APP-2025-004', 'company' => '바오스', 'standard' => 'EnMS', 'type' => '사후(1차)', 'status' => 'approved', 'date' => '2025-12-01'],
    ['id' => 5, 'number' => 'APP-2025-005', 'company' => '베스트원㈜', 'standard' => 'QMS/2015', 'type' => '갱신', 'status' => 'approved', 'date' => '2025-12-02'],
];

$statusLabels = [
    'draft' => '작성중',
    'submitted' => '제출됨',
    'reviewing' => '검토중',
    'approved' => '승인됨',
    'rejected' => '반려됨'
];

$statusColors = [
    'draft' => '#95a5a6',
    'submitted' => '#f1c40f',
    'reviewing' => '#e67e22',
    'approved' => '#27ae60',
    'rejected' => '#e74c3c'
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
                        <li><a href="list.php" class="active">신청서</a></li>
                        <li><a href="audit-days.php">심사일수산정표</a></li>
                        <li><a href="contract.php">계약서</a></li>
                        <li><a href="decision-report.php">인증결정보고서</a></li>
                        <li><a href="documents.php">공문</a></li>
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
                        <li><a href="../reports/list.php">보고서접수</a></li>
                        <li><a href="../reports/completed.php">검토완료</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </aside>

    <!-- 메인 컨텐츠 -->
    <div class="content-area">
        <h2 class="page-title">신청서</h2>

        <?php echo getFlashMessage(); ?>

        <!-- 검색 영역 -->
        <div class="search-box">
            <div class="search-box-header">검색</div>
            <form method="GET" action="">
                <div class="search-row">
                    <select name="search_type">
                        <option value="company">업체명</option>
                        <option value="number">신청번호</option>
                    </select>
                    <input type="text" name="keyword" placeholder="검색어 입력">
                    <select name="standard">
                        <option value="">규격 전체</option>
                        <option value="QMS/2015">QMS/2015</option>
                        <option value="EMS/2015">EMS/2015</option>
                        <option value="OHS/2018">OHS/2018</option>
                        <option value="FSMS">FSMS</option>
                    </select>
                    <select name="status">
                        <option value="">상태 전체</option>
                        <option value="draft">작성중</option>
                        <option value="submitted">제출됨</option>
                        <option value="reviewing">검토중</option>
                        <option value="approved">승인됨</option>
                        <option value="rejected">반려됨</option>
                    </select>
                    <button type="submit" class="btn btn-search">검색</button>
                </div>
            </form>
        </div>

        <!-- 액션 버튼 -->
        <div style="margin-bottom: 15px; text-align: right;">
            <a href="create.php" class="btn btn-primary">+ 새 신청서</a>
        </div>

        <!-- 신청서 목록 테이블 -->
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 30px;"><input type="checkbox" id="checkAll"></th>
                    <th>신청번호</th>
                    <th>업체명</th>
                    <th>인증규격</th>
                    <th>심사유형</th>
                    <th>상태</th>
                    <th>신청일</th>
                    <th style="width: 150px;">관리</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($applications as $app): ?>
                <tr>
                    <td><input type="checkbox" name="ids[]" value="<?php echo $app['id']; ?>"></td>
                    <td><a href="view.php?id=<?php echo $app['id']; ?>" style="color: #3498db;"><?php echo h($app['number']); ?></a></td>
                    <td><?php echo h($app['company']); ?></td>
                    <td><?php echo h($app['standard']); ?></td>
                    <td><?php echo h($app['type']); ?></td>
                    <td>
                        <span class="badge" style="background: <?php echo $statusColors[$app['status']]; ?>; color: white;">
                            <?php echo $statusLabels[$app['status']]; ?>
                        </span>
                    </td>
                    <td><?php echo h($app['date']); ?></td>
                    <td>
                        <a href="view.php?id=<?php echo $app['id']; ?>" class="btn btn-primary" style="padding: 3px 8px; font-size: 11px;">보기</a>
                        <a href="edit.php?id=<?php echo $app['id']; ?>" class="btn btn-success" style="padding: 3px 8px; font-size: 11px;">수정</a>
                        <a href="documents.php?app_id=<?php echo $app['id']; ?>" class="btn" style="padding: 3px 8px; font-size: 11px; background: #9b59b6; color: white;">문서</a>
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
