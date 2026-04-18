-- ============================================================
--  Shree Technology Data Entry System — Database Setup
-- ============================================================

-- ------------------------------------------------------------
-- DATA ENTRY SERVICES (New Feature)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS data_entry_services (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    client_id       INT NOT NULL,
    service_name    VARCHAR(150) NOT NULL,
    description     TEXT,
    has_land_module TINYINT(1) DEFAULT 0 COMMENT 'Toggle Land/Survey details',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE
);

-- Update applications table to link with a service
ALTER TABLE applications ADD COLUMN service_id INT NULL AFTER client_id;
ALTER TABLE applications ADD CONSTRAINT fk_app_service FOREIGN KEY (service_id) REFERENCES data_entry_services(id) ON DELETE SET NULL;

-- Update form_fields to link with a service optionally
ALTER TABLE form_fields ADD COLUMN service_id INT NULL AFTER client_id;
ALTER TABLE form_fields ADD CONSTRAINT fk_field_service FOREIGN KEY (service_id) REFERENCES data_entry_services(id) ON DELETE CASCADE;

-- ------------------------------------------------------------
-- CLIENTS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS clients (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    company_name  VARCHAR(150) NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ------------------------------------------------------------
-- USERS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('admin','employee','client') NOT NULL DEFAULT 'employee',
    client_id   INT NULL,
    is_active   TINYINT(1) NOT NULL DEFAULT 1,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE SET NULL
);

-- ------------------------------------------------------------
-- APPLICATIONS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS applications (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    application_id  VARCHAR(50)  NOT NULL UNIQUE,
    client_id       INT          NOT NULL,
    pdf_link        VARCHAR(500) NOT NULL,
    state           VARCHAR(100) DEFAULT NULL,
    status          ENUM('pending','draft','submitted','approved','rejected') NOT NULL DEFAULT 'pending',
    assigned_to     INT NULL COMMENT 'employee user id',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id)    REFERENCES clients(id)  ON DELETE CASCADE,
    FOREIGN KEY (assigned_to)  REFERENCES users(id)    ON DELETE SET NULL
);

-- ------------------------------------------------------------
-- APPLICATION DATA (dynamic form fields)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS application_data (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    application_id  VARCHAR(50)  NOT NULL,
    field_name      VARCHAR(100) NOT NULL,
    field_value     TEXT,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_app_field (application_id, field_name)
);

-- ------------------------------------------------------------
-- APPLICATION ORDERS (Survey Details)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS application_orders (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    application_id  VARCHAR(50)  NOT NULL,
    district        VARCHAR(100),
    tehsil          VARCHAR(100),
    village         VARCHAR(100),
    survey_number   VARCHAR(100),
    FOREIGN KEY (application_id) REFERENCES applications(application_id) ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- ORDER OWNERS (Land Owners)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS order_owners (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    order_id        INT NOT NULL,
    owner_name      VARCHAR(150),
    land_size       VARCHAR(50),
    share_of_land   VARCHAR(50),
    khata_number    VARCHAR(50),
    FOREIGN KEY (order_id) REFERENCES application_orders(id) ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- APPLICATION LOGS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS application_logs (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    application_id  VARCHAR(50)  NOT NULL,
    user_id         INT          NOT NULL,
    action          ENUM('created','draft','submit','reject_employee','reject_admin','approve','archive','delete') NOT NULL,
    reason          TEXT,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- FORM FIELD DEFINITIONS (admin configurable per client)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS form_fields (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    client_id    INT NOT NULL,
    field_name   VARCHAR(100) NOT NULL,
    field_label  VARCHAR(150) NOT NULL,
    field_type   ENUM('text','number','date','select','textarea','email','phone') NOT NULL DEFAULT 'text',
    field_options TEXT NULL COMMENT 'JSON array for select options',
    is_required  TINYINT(1) NOT NULL DEFAULT 0,
    sort_order   INT NOT NULL DEFAULT 0,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE
);

-- ============================================================
-- SEED DATA
-- ============================================================

-- Default clients
INSERT INTO clients (company_name) VALUES
    ('Acme Corporation'),
    ('BuildRight Ltd'),
    ('FarmFresh Agro');

-- Default admin password: Admin@123
INSERT INTO users (name, email, password, role, client_id) VALUES
    ('Super Admin', 'admin@shreetech.com',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL);

-- Employee: Emp@123
INSERT INTO users (name, email, password, role, client_id) VALUES
    ('Rasmi Ranjan Jena', 'rasmi@shreetech.com',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', NULL),
    ('Amit Kumar', 'amit@shreetech.com',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', NULL);

-- Client users (password: Client@123)
INSERT INTO users (name, email, password, role, client_id) VALUES
    ('Acme Admin',      'client1@acme.com',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 1),
    ('BuildRight Admin','client2@buildright.com',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 2);

-- Sample applications
INSERT INTO applications (application_id, client_id, pdf_link, status) VALUES
    ('APP-2024-001', 1, 'https://drive.google.com/file/d/1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs/preview', 'pending'),
    ('APP-2024-002', 1, 'https://drive.google.com/file/d/1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs/preview', 'pending'),
    ('APP-2024-003', 2, 'https://drive.google.com/file/d/1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs/preview', 'pending'),
    ('APP-2024-004', 3, 'https://drive.google.com/file/d/1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs/preview', 'pending');

-- Hardcoded Sample Data for Land Details (APP-2024-001)
INSERT INTO application_data (application_id, field_name, field_value) VALUES 
    ('APP-2024-001', 'applicant_name', 'Suresh Patel'),
    ('APP-2024-001', 'loan_amount', '250000'),
    ('APP-2024-001', 'dob', '1988-03-15');

INSERT INTO application_orders (application_id, district, tehsil, village, survey_number) VALUES 
    ('APP-2024-001', 'Khordha', 'Bhubaneswar', 'Patia', 'SN-102/P');

-- Inserting Land Owner details (Khata, Share, Size)
-- Note: Assuming the ID generated for the above order is 1
INSERT INTO order_owners (order_id, owner_name, land_size, share_of_land, khata_number) VALUES 
    (1, 'Suresh Patel', '0.50 Acre', '1/2', 'KH-554'),
    (1, 'Ramesh Patel', '0.50 Acre', '1/2', 'KH-554');

-- Form fields for client 1
INSERT INTO form_fields (client_id, field_name, field_label, field_type, is_required, sort_order) VALUES
    (1, 'applicant_name',  'Applicant Name',     'text',     1, 1),
    (1, 'dob',             'Date of Birth',       'date',     1, 2),
    (1, 'phone',           'Phone Number',        'phone',    1, 3),
    (1, 'address',         'Full Address',        'textarea', 1, 4),
    (1, 'loan_amount',     'Loan Amount (₹)',     'number',   1, 5),
    (1, 'purpose',         'Purpose of Loan',     'select',   1, 6),
    (1, 'remarks',         'Additional Remarks',  'textarea', 0, 7);

INSERT INTO form_fields (client_id, field_name, field_label, field_type, field_options, is_required, sort_order) VALUES
    (1, 'purpose', 'Purpose of Loan', 'select',
     '["Home Loan","Business Loan","Education Loan","Vehicle Loan","Personal Loan"]', 1, 6);

-- Form fields for client 2
INSERT INTO form_fields (client_id, field_name, field_label, field_type, is_required, sort_order) VALUES
    (2, 'contractor_name', 'Contractor Name',   'text',   1, 1),
    (2, 'project_site',    'Project Site',       'text',   1, 2),
    (2, 'work_type',       'Type of Work',       'text',   1, 3),
    (2, 'start_date',      'Start Date',         'date',   1, 4),
    (2, 'contract_value',  'Contract Value (₹)', 'number', 1, 5),
    (2, 'remarks',         'Remarks',            'textarea',0, 6);
