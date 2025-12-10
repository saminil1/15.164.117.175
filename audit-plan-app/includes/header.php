<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@300;400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="app-container">
        <!-- 상단 헤더 -->
        <header class="main-header">
            <div class="header-left">
                <div class="logo">
                    <img src="<?php echo APP_URL; ?>/assets/images/logo.png" alt="Logo" onerror="this.style.display='none'">
                    <span class="company-name">(주)아이지씨인증원</span>
                </div>
            </div>
            <div class="header-right">
                <nav class="header-nav">
                    <a href="#">Intranet</a>
                    <span>|</span>
                    <a href="#">홈페이지</a>
                    <span>|</span>
                    <a href="#">현재접속자</a>
                    <span>|</span>
                    <a href="#">관리자</a>
                    <span>|</span>
                    <a href="#">본인정보변경</a>
                    <span>|</span>
                    <a href="logout.php">로그아웃</a>
                </nav>
            </div>
        </header>

        <!-- 메인 네비게이션 -->
        <nav class="main-nav">
            <ul>
                <li><a href="#">거래처관리</a></li>
                <li class="active"><a href="<?php echo APP_URL; ?>/index.php">심사계획표</a></li>
                <li><a href="#">자원관리</a></li>
                <li><a href="#">결제관리</a></li>
                <li><a href="#">전송관리</a></li>
                <li><a href="#">사내커뮤니티</a></li>
            </ul>
        </nav>

        <!-- 서브 네비게이션 -->
        <nav class="sub-nav">
            <ul>
                <li><a href="<?php echo APP_URL; ?>/modules/application/list.php">신청서</a></li>
                <li><a href="<?php echo APP_URL; ?>/modules/audit-plan/calendar.php">심사계획</a></li>
                <li><a href="<?php echo APP_URL; ?>/modules/audit-status/list.php">심사진행여부조회</a></li>
                <li><a href="<?php echo APP_URL; ?>/modules/reports/list.php">보고서접수</a></li>
            </ul>
        </nav>

        <!-- 메인 컨텐츠 영역 -->
        <div class="main-content">
            <div class="content-wrapper">
