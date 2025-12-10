/**
 * 심사계획표 메인 JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {

    // 전체 선택 체크박스
    initCheckAll();

    // 컨텍스트 메뉴
    initContextMenu();

    // 모달
    initModal();

    // 날짜 포맷팅
    initDateFormat();

});

/**
 * 전체 선택 체크박스 초기화
 */
function initCheckAll() {
    const checkAll = document.getElementById('checkAll');
    if (checkAll) {
        checkAll.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('input[type="checkbox"][name="ids[]"]');
            checkboxes.forEach(cb => cb.checked = this.checked);
        });
    }
}

/**
 * 컨텍스트 메뉴 초기화
 */
function initContextMenu() {
    const auditItems = document.querySelectorAll('.audit-item');
    let contextMenu = null;

    auditItems.forEach(item => {
        item.addEventListener('contextmenu', function(e) {
            e.preventDefault();

            // 기존 메뉴 제거
            if (contextMenu) {
                contextMenu.remove();
            }

            // 새 컨텍스트 메뉴 생성
            contextMenu = document.createElement('div');
            contextMenu.className = 'context-menu';
            contextMenu.innerHTML = `
                <ul>
                    <li><a href="#" onclick="showCompanyInfo()"><span class="icon">📋</span> 업체정보</a></li>
                    <li><a href="#" onclick="showRelatedDocs()"><span class="icon">📄</span> 관련문서</a></li>
                    <li><a href="#" onclick="sendEmail()"><span class="icon">📧</span> 공문전송</a></li>
                    <li><a href="#" onclick="showContract()"><span class="icon">📝</span> 계약서</a></li>
                    <li><a href="#" onclick="showDecisionReport()"><span class="icon">📊</span> 인증결정보고서</a></li>
                    <li><a href="#" onclick="showAuditInfo()"><span class="icon">📅</span> 심사일정보</a></li>
                    <li><a href="#" onclick="showAuditPlan()"><span class="icon">📋</span> 심사계획서</a></li>
                    <li><a href="#" onclick="showAuditAssignment()"><span class="icon">👥</span> Audit Assignment</a></li>
                    <li><a href="#" onclick="printCertificate()"><span class="icon">🖨️</span> 인증서인쇄</a></li>
                    <li><a href="#" onclick="showPayment()"><span class="icon">💰</span> 입금현황</a></li>
                    <li><a href="#" onclick="sendSMS()"><span class="icon">💬</span> 담당자SMS 발송</a></li>
                    <li><a href="#" onclick="sendEmailNotice()"><span class="icon">✉️</span> 이메일발송</a></li>
                    <li><a href="#" onclick="goToHomepage()"><span class="icon">🌐</span> 홈페이지</a></li>
                    <li><a href="#" onclick="editInfo()"><span class="icon">✏️</span> 정보수정</a></li>
                </ul>
            `;

            contextMenu.style.left = e.pageX + 'px';
            contextMenu.style.top = e.pageY + 'px';
            document.body.appendChild(contextMenu);
        });
    });

    // 클릭 시 컨텍스트 메뉴 닫기
    document.addEventListener('click', function() {
        if (contextMenu) {
            contextMenu.remove();
            contextMenu = null;
        }
    });
}

/**
 * 모달 초기화
 */
function initModal() {
    // 모달 닫기 버튼
    document.querySelectorAll('.modal-close').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.modal').classList.remove('active');
        });
    });

    // 모달 외부 클릭 시 닫기
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('active');
            }
        });
    });
}

/**
 * 모달 열기
 */
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
    }
}

/**
 * 모달 닫기
 */
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
    }
}

/**
 * 날짜 포맷팅 초기화
 */
function initDateFormat() {
    // date input에 기본값 설정
    const today = new Date().toISOString().split('T')[0];
    document.querySelectorAll('input[type="date"]').forEach(input => {
        if (!input.value && input.hasAttribute('data-default-today')) {
            input.value = today;
        }
    });
}

/**
 * 컨텍스트 메뉴 액션 함수들
 */
function showCompanyInfo() {
    alert('업체정보 페이지로 이동합니다.');
}

function showRelatedDocs() {
    alert('관련문서 페이지로 이동합니다.');
}

function sendEmail() {
    alert('공문전송 페이지로 이동합니다.');
}

function showContract() {
    alert('계약서 페이지로 이동합니다.');
}

function showDecisionReport() {
    alert('인증결정보고서 페이지로 이동합니다.');
}

function showAuditInfo() {
    alert('심사일정보 페이지로 이동합니다.');
}

function showAuditPlan() {
    alert('심사계획서 페이지로 이동합니다.');
}

function showAuditAssignment() {
    alert('Audit Assignment 페이지로 이동합니다.');
}

function printCertificate() {
    alert('인증서 인쇄 페이지로 이동합니다.');
}

function showPayment() {
    alert('입금현황 페이지로 이동합니다.');
}

function sendSMS() {
    alert('SMS 발송 기능을 실행합니다.');
}

function sendEmailNotice() {
    alert('이메일 발송 기능을 실행합니다.');
}

function goToHomepage() {
    alert('홈페이지로 이동합니다.');
}

function editInfo() {
    alert('정보수정 페이지로 이동합니다.');
}

/**
 * AJAX 요청 함수
 */
function ajax(url, method = 'GET', data = null) {
    return new Promise((resolve, reject) => {
        const xhr = new XMLHttpRequest();
        xhr.open(method, url);
        xhr.setRequestHeader('Content-Type', 'application/json');
        xhr.onload = () => {
            if (xhr.status >= 200 && xhr.status < 300) {
                resolve(JSON.parse(xhr.responseText));
            } else {
                reject(xhr.statusText);
            }
        };
        xhr.onerror = () => reject(xhr.statusText);
        xhr.send(data ? JSON.stringify(data) : null);
    });
}

/**
 * 알림 표시
 */
function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    alertDiv.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; padding: 15px 25px;';

    document.body.appendChild(alertDiv);

    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}

/**
 * 확인 대화상자
 */
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

/**
 * 로딩 표시
 */
function showLoading() {
    const loading = document.createElement('div');
    loading.id = 'loading';
    loading.innerHTML = '<div class="loading-spinner"></div>';
    loading.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    `;
    document.body.appendChild(loading);
}

function hideLoading() {
    const loading = document.getElementById('loading');
    if (loading) {
        loading.remove();
    }
}
