-- 심사계획표 데이터베이스 스키마
-- Database: audit_plan_db

CREATE DATABASE IF NOT EXISTS audit_plan_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE audit_plan_db;

-- 사용자 테이블
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('admin', 'manager', 'auditor', 'user') DEFAULT 'user',
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 심사원 테이블
CREATE TABLE auditors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    specialization TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- 업체 테이블
CREATE TABLE companies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    business_number VARCHAR(50),
    representative VARCHAR(100),
    address TEXT,
    phone VARCHAR(20),
    email VARCHAR(100),
    country VARCHAR(50) DEFAULT '한국',
    industry VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 인증규격 테이블
CREATE TABLE certification_standards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE
);

-- 인증규격 기본 데이터
INSERT INTO certification_standards (code, name) VALUES
('QMS/2015', 'ISO 9001:2015 품질경영시스템'),
('EMS/2015', 'ISO 14001:2015 환경경영시스템'),
('OHS/2018', 'ISO 45001:2018 안전보건경영시스템'),
('FSMS', 'ISO 22000 식품안전경영시스템'),
('ISMS', 'ISO 27001 정보보안경영시스템'),
('PIMS', '개인정보보호 경영시스템'),
('EnMS', 'ISO 50001 에너지경영시스템'),
('COSM', '화장품 GMP'),
('ABMS', 'ISO 37001 부패방지경영시스템'),
('CMS', 'ISO 22716 화장품 GMP');

-- 신청서 테이블
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_number VARCHAR(50) NOT NULL UNIQUE,
    company_id INT NOT NULL,
    standard_id INT NOT NULL,
    audit_type ENUM('initial', 'surveillance', 'renewal', 'transfer', 'other') NOT NULL,
    audit_type_detail VARCHAR(50), -- 사후(1차), 사후(2차) 등
    stage ENUM('Stage 1', 'Stage 2') DEFAULT 'Stage 2',
    scope TEXT,
    status ENUM('draft', 'submitted', 'reviewing', 'approved', 'rejected') DEFAULT 'draft',
    submitted_at DATETIME,
    approved_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id),
    FOREIGN KEY (standard_id) REFERENCES certification_standards(id)
);

-- 심사일수산정표 테이블
CREATE TABLE audit_days_calculation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,
    employee_count INT,
    site_count INT DEFAULT 1,
    shift_count INT DEFAULT 1,
    complexity_factor DECIMAL(3,2) DEFAULT 1.00,
    calculated_days DECIMAL(5,2),
    stage1_days DECIMAL(5,2),
    stage2_days DECIMAL(5,2),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
);

-- 계약서 테이블
CREATE TABLE contracts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,
    contract_number VARCHAR(50),
    contract_date DATE,
    contract_amount DECIMAL(15,2),
    payment_terms TEXT,
    validity_start DATE,
    validity_end DATE,
    status ENUM('draft', 'sent', 'signed', 'active', 'expired', 'terminated') DEFAULT 'draft',
    file_path VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
);

-- 심사계획 테이블
CREATE TABLE audit_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,
    plan_number VARCHAR(50),
    audit_date DATE NOT NULL,
    audit_end_date DATE,
    location VARCHAR(200),
    lead_auditor_id INT,
    status ENUM('planned', 'confirmed', 'in_progress', 'completed', 'cancelled') DEFAULT 'planned',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE,
    FOREIGN KEY (lead_auditor_id) REFERENCES auditors(id) ON DELETE SET NULL
);

-- 심사팀 구성 테이블
CREATE TABLE audit_team (
    id INT AUTO_INCREMENT PRIMARY KEY,
    audit_plan_id INT NOT NULL,
    auditor_id INT NOT NULL,
    role ENUM('lead', 'member', 'observer', 'trainee') DEFAULT 'member',
    assigned_areas TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (audit_plan_id) REFERENCES audit_plans(id) ON DELETE CASCADE,
    FOREIGN KEY (auditor_id) REFERENCES auditors(id) ON DELETE CASCADE
);

-- 인증결정보고서 테이블
CREATE TABLE certification_decision_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,
    audit_plan_id INT,
    report_number VARCHAR(50),
    decision ENUM('approved', 'conditional', 'rejected', 'pending') DEFAULT 'pending',
    decision_date DATE,
    certificate_number VARCHAR(100),
    certificate_issue_date DATE,
    certificate_expiry_date DATE,
    findings_summary TEXT,
    recommendations TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE,
    FOREIGN KEY (audit_plan_id) REFERENCES audit_plans(id) ON DELETE SET NULL
);

-- 공문 테이블
CREATE TABLE official_documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT,
    document_type ENUM('notification', 'request', 'approval', 'rejection', 'certificate', 'other') NOT NULL,
    document_number VARCHAR(50),
    title VARCHAR(200) NOT NULL,
    content TEXT,
    recipient VARCHAR(200),
    sent_date DATE,
    file_path VARCHAR(500),
    status ENUM('draft', 'sent', 'received', 'archived') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE SET NULL
);

-- 보고서 테이블
CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    audit_plan_id INT NOT NULL,
    report_type ENUM('audit_report', 'nc_report', 'ca_report', 'summary') NOT NULL,
    report_number VARCHAR(50),
    submitted_by INT,
    submitted_at DATETIME,
    review_status ENUM('not_submitted', 'submitted', 'under_review', 'approved', 'rejected') DEFAULT 'not_submitted',
    reviewed_by INT,
    reviewed_at DATETIME,
    review_comments TEXT,
    file_path VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (audit_plan_id) REFERENCES audit_plans(id) ON DELETE CASCADE,
    FOREIGN KEY (submitted_by) REFERENCES auditors(id) ON DELETE SET NULL,
    FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL
);

-- 인증기관 테이블 (심사를 의뢰받는 기관)
CREATE TABLE certification_bodies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    code VARCHAR(50),
    contact_person VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 인증기관 기본 데이터
INSERT INTO certification_bodies (name, code) VALUES
('IPNS(임태승)', 'IPNS'),
('위드시스템(최이영)', 'WIDS'),
('한국경영표준원(이정은)', 'KMS'),
('개인회사(김주식)', 'KJS'),
('뉴지엠씨(이우평)', 'NGMC'),
('(주)비전경영기술원(이경수)', 'VMT'),
('자체(IGC)', 'IGC'),
('제로투원파트너스(최보라)', 'ZTO'),
('강소혁신진흥협회(현지훈)', 'KSI'),
('해움(김종식)', 'HAUM');

-- 인덱스 생성
CREATE INDEX idx_applications_company ON applications(company_id);
CREATE INDEX idx_applications_standard ON applications(standard_id);
CREATE INDEX idx_applications_status ON applications(status);
CREATE INDEX idx_audit_plans_date ON audit_plans(audit_date);
CREATE INDEX idx_audit_plans_status ON audit_plans(status);
CREATE INDEX idx_reports_status ON reports(review_status);
