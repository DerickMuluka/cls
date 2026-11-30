CREATE DATABASE cls_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cls_db;

-- ============================================================
-- USERS - all roles, unique identification number
-- ============================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    unique_number VARCHAR(30) NOT NULL UNIQUE,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    phone VARCHAR(40) DEFAULT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','principal','lecturer','student') NOT NULL DEFAULT 'student',
    status ENUM('pending','active','suspended','rejected') NOT NULL DEFAULT 'pending',
    must_change_password TINYINT(1) NOT NULL DEFAULT 0,
    bio TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_role_status (role, status),
    INDEX idx_unique_number (unique_number)
) ENGINE=InnoDB;

-- ============================================================
-- DEPARTMENTS
-- ============================================================
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    code VARCHAR(20) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL,
    head_id INT DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (head_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- COURSES (at least 5 per department)
-- ============================================================
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL UNIQUE,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    department_id INT NOT NULL,
    lecturer_id INT DEFAULT NULL,
    duration_weeks INT NOT NULL DEFAULT 8,
    skill_level ENUM('Certificate','Diploma','Advanced') NOT NULL DEFAULT 'Certificate',
    fee DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    image_url VARCHAR(500) DEFAULT NULL,
    learning_outcomes TEXT DEFAULT NULL,
    capacity INT NOT NULL DEFAULT 30,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
    FOREIGN KEY (lecturer_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- COURSE UNITS (units within a course)
-- ============================================================
CREATE TABLE course_units (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    unit_code VARCHAR(30) NOT NULL UNIQUE,
    unit_title VARCHAR(150) NOT NULL,
    description TEXT DEFAULT NULL,
    credit_hours INT NOT NULL DEFAULT 3,
    lecturer_id INT DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (lecturer_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- ENROLLMENTS
-- ============================================================
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    enrollment_date DATE NOT NULL DEFAULT (CURRENT_DATE),
    status ENUM('pending','approved','rejected','completed') NOT NULL DEFAULT 'pending',
    reviewed_by INT DEFAULT NULL,
    reviewed_at TIMESTAMP NULL,
    notes VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_enrollment (user_id, course_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- NOTES / LEARNING MATERIALS
-- ============================================================
CREATE TABLE notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    unit_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT DEFAULT NULL,
    file_path VARCHAR(500) DEFAULT NULL,
    external_url VARCHAR(500) DEFAULT NULL,
    tutorial_url VARCHAR(500) DEFAULT NULL,
    uploaded_by INT DEFAULT NULL,
    is_public TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (unit_id) REFERENCES course_units(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- ASSIGNMENTS
-- ============================================================
CREATE TABLE assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    unit_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    instructions TEXT NOT NULL,
    attachment_path VARCHAR(500) DEFAULT NULL,
    due_date DATETIME NOT NULL,
    max_score INT NOT NULL DEFAULT 100,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (unit_id) REFERENCES course_units(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE assignment_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    assignment_id INT NOT NULL,
    user_id INT NOT NULL,
    file_path VARCHAR(500) DEFAULT NULL,
    text_answer TEXT DEFAULT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    score INT DEFAULT NULL,
    feedback TEXT DEFAULT NULL,
    graded_by INT DEFAULT NULL,
    graded_at TIMESTAMP NULL,
    UNIQUE KEY uniq_submission (assignment_id, user_id),
    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (graded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- ONLINE CLASSES (Zoom / Meet / etc)
-- ============================================================
CREATE TABLE online_classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    unit_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    platform ENUM('Zoom','Google Meet','Microsoft Teams','Other') NOT NULL DEFAULT 'Zoom',
    meeting_url VARCHAR(500) NOT NULL,
    meeting_id VARCHAR(100) DEFAULT NULL,
    passcode VARCHAR(100) DEFAULT NULL,
    scheduled_at DATETIME NOT NULL,
    duration_minutes INT NOT NULL DEFAULT 60,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (unit_id) REFERENCES course_units(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- EXAMS (CAT1, CAT2, MAIN)
-- ============================================================
CREATE TABLE exams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    unit_id INT NOT NULL,
    exam_type ENUM('CAT1','CAT2','MAIN') NOT NULL,
    title VARCHAR(150) NOT NULL,
    duration_minutes INT NOT NULL DEFAULT 60,
    total_marks INT NOT NULL DEFAULT 100,
    starts_at DATETIME NOT NULL,
    ends_at DATETIME NOT NULL,
    instructions TEXT DEFAULT NULL,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (unit_id) REFERENCES course_units(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE exam_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_id INT NOT NULL,
    question_text TEXT NOT NULL,
    option_a VARCHAR(500) DEFAULT NULL,
    option_b VARCHAR(500) DEFAULT NULL,
    option_c VARCHAR(500) DEFAULT NULL,
    option_d VARCHAR(500) DEFAULT NULL,
    correct_option ENUM('A','B','C','D') DEFAULT NULL,
    marks INT NOT NULL DEFAULT 1,
    position INT NOT NULL DEFAULT 0,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE exam_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_id INT NOT NULL,
    user_id INT NOT NULL,
    started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    finished_at TIMESTAMP NULL,
    score INT DEFAULT NULL,
    status ENUM('in_progress','submitted','auto_submitted','cheating') NOT NULL DEFAULT 'in_progress',
    proctor_notes TEXT DEFAULT NULL,
    UNIQUE KEY uniq_attempt (exam_id, user_id),
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE exam_answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    attempt_id INT NOT NULL,
    question_id INT NOT NULL,
    answer ENUM('A','B','C','D') DEFAULT NULL,
    FOREIGN KEY (attempt_id) REFERENCES exam_attempts(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES exam_questions(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE exam_proctor_events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    attempt_id INT NOT NULL,
    event_type ENUM('tab_switch','copy','paste','blur','devtools','webcam_snapshot','fullscreen_exit') NOT NULL,
    detail VARCHAR(500) DEFAULT NULL,
    snapshot_path VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (attempt_id) REFERENCES exam_attempts(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- UNIT RESULTS (CAT1, CAT2, MAIN)
-- ============================================================
CREATE TABLE unit_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    unit_id INT NOT NULL,
    cat1 INT DEFAULT NULL,
    cat2 INT DEFAULT NULL,
    main_exam INT DEFAULT NULL,
    total INT GENERATED ALWAYS AS (COALESCE(cat1,0) + COALESCE(cat2,0) + COALESCE(main_exam,0)) STORED,
    grade VARCHAR(3) DEFAULT NULL,
    remarks VARCHAR(50) DEFAULT NULL,
    recorded_by INT DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_result (user_id, unit_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (unit_id) REFERENCES course_units(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- CONTACT MESSAGES
-- ============================================================
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    subject VARCHAR(160) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- GALLERY
-- ============================================================
CREATE TABLE gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    image_url VARCHAR(500) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'general',
    display_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- ACTIVITY LOG
-- ============================================================
CREATE TABLE activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    action VARCHAR(100) NOT NULL,
    details VARCHAR(500) DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- SEED: default admin (password Admin@2025)
-- ============================================================
INSERT INTO users (unique_number, full_name, email, phone, password_hash, role, status)
VALUES ('ADM-001', 'System Administrator', 'admin@coastlearning.ac.ke', '+254700123456',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');

-- ============================================================
-- SEED: departments (each with 5 courses, each course with units)
-- ============================================================
INSERT INTO departments (name, code, description) VALUES
('Information Technology', 'IT', 'Software, hardware and networking programs'),
('Business Studies', 'BS', 'Business, accounting and entrepreneurship programs'),
('Digital Media', 'DM', 'Graphic design, video and content creation'),
('Languages', 'LG', 'English and communication programs');

-- IT courses
INSERT INTO courses (course_code, title, description, department_id, duration_weeks, skill_level, fee, image_url, learning_outcomes, capacity) VALUES
('IT-101', 'Computer Fundamentals', 'Master hardware, OS and file management.', 1, 8, 'Certificate', 2500, 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80', 'Identify hardware;Organise files;Troubleshoot', 30),
('IT-102', 'Web Development', 'Build responsive websites with HTML, CSS, JS.', 1, 12, 'Diploma', 5500, 'https://images.unsplash.com/photo-1542831371-29b0f74f9713?w=800&q=80', 'Write HTML5;Style with CSS;Add JS interactivity', 25),
('IT-103', 'Database Management', 'SQL, schema design and administration.', 1, 10, 'Diploma', 4800, 'https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=800&q=80', 'Design schemas;Write SQL;Backup and restore', 25),
('IT-104', 'Networking Essentials', 'IP addressing, routing and network security.', 1, 10, 'Diploma', 5000, 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=800&q=80', 'Configure networks;Troubleshoot connectivity', 20),
('IT-105', 'Python Programming', 'Python for automation and data work.', 1, 12, 'Diploma', 6000, 'https://images.unsplash.com/photo-1526379095098-d400fd0bf935?w=800&q=80', 'Write Python programs;Use libraries;Automate tasks', 25);

-- Business courses
INSERT INTO courses (course_code, title, description, department_id, duration_weeks, skill_level, fee, image_url, learning_outcomes, capacity) VALUES
('BS-101', 'Business Administration', 'Core business principles and management.', 2, 12, 'Diploma', 5000, 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=800&q=80', 'Understand management;Plan business', 30),
('BS-102', 'Accounting Fundamentals', 'Bookkeeping and financial statements.', 2, 10, 'Certificate', 4200, 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=800&q=80', 'Keep books;Prepare statements', 30),
('BS-103', 'Entrepreneurship', 'Start and grow a business.', 2, 8, 'Certificate', 3800, 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=800&q=80', 'Write business plan;Pitch ideas', 25),
('BS-104', 'Marketing Principles', 'Market research and promotion.', 2, 8, 'Certificate', 4000, 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&q=80', 'Segment markets;Run campaigns', 25),
('BS-105', 'Human Resource Management', 'Staffing, training and performance.', 2, 10, 'Diploma', 4500, 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?w=800&q=80', 'Recruit staff;Manage performance', 25);

-- Digital Media courses
INSERT INTO courses (course_code, title, description, department_id, duration_weeks, skill_level, fee, image_url, learning_outcomes, capacity) VALUES
('DM-101', 'Graphic Design', 'Design with vector and raster tools.', 3, 10, 'Diploma', 5200, 'https://images.unsplash.com/photo-1558655146-9f40138edfeb?w=800&q=80', 'Design logos;Layout posters', 20),
('DM-102', 'Video Production', 'Shoot and edit professional video.', 3, 10, 'Diploma', 5500, 'https://images.unsplash.com/photo-1492619375914-88005aa9e8fb?w=800&q=80', 'Shoot footage;Edit videos', 20),
('DM-103', 'Photography', 'Camera fundamentals and image editing.', 3, 8, 'Certificate', 4000, 'https://images.unsplash.com/photo-1452587925148-ce544e77e70d?w=800&q=80', 'Use DSLR;Edit in Lightroom', 20),
('DM-104', 'Social Media Management', 'Manage and grow social channels.', 3, 8, 'Certificate', 3800, 'https://images.unsplash.com/photo-1611162617474-5b21e879e113?w=800&q=80', 'Plan content;Analyse analytics', 25),
('DM-105', 'Content Writing', 'Write for web and marketing.', 3, 8, 'Certificate', 3500, 'https://images.unsplash.com/photo-1455390582262-044cdead277a?w=800&q=80', 'Write SEO copy;Blog posts', 25);

-- Languages courses
INSERT INTO courses (course_code, title, description, department_id, duration_weeks, skill_level, fee, image_url, learning_outcomes, capacity) VALUES
('LG-101', 'English Communication', 'Speaking and writing for work.', 4, 8, 'Certificate', 3000, 'https://images.unsplash.com/photo-1543269865-cbf427effbad?w=800&q=80', 'Speak clearly;Write professionally', 30),
('LG-102', 'Kiswahili Studies', 'Advanced Kiswahili language.', 4, 8, 'Certificate', 2800, 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=800&q=80', 'Compose;Translate', 30),
('LG-103', 'French for Beginners', 'Introductory French.', 4, 10, 'Certificate', 3500, 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=800&q=80', 'Basic conversation', 25),
('LG-104', 'Public Speaking', 'Confident presentation skills.', 4, 6, 'Certificate', 2800, 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=800&q=80', 'Deliver speeches', 25),
('LG-105', 'Technical Writing', 'Documentation and reports.', 4, 8, 'Certificate', 3200, 'https://images.unsplash.com/photo-1455390582262-044cdead277a?w=800&q=80', 'Write manuals;Structured reports', 25);

-- ============================================================
-- SEED: units for each course (3-4 units per course)
-- ============================================================
-- IT-101
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(1,'IT101-U1','Computer Hardware Basics',3),(1,'IT101-U2','Operating Systems',3),(1,'IT101-U3','File Management',3),(1,'IT101-U4','Basic Troubleshooting',3);
-- IT-102
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(2,'IT102-U1','HTML5 Structure',3),(2,'IT102-U2','CSS3 Styling',3),(2,'IT102-U3','JavaScript Fundamentals',3),(2,'IT102-U4','Responsive Design',3);
-- IT-103
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(3,'IT103-U1','Relational Model',3),(3,'IT103-U2','SQL Basics',3),(3,'IT103-U3','Normalisation',3),(3,'IT103-U4','Backup and Recovery',3);
-- IT-104
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(4,'IT104-U1','OSI Model',3),(4,'IT104-U2','IP Addressing',3),(4,'IT104-U3','Routing',3),(4,'IT104-U4','Network Security',3);
-- IT-105
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(5,'IT105-U1','Python Syntax',3),(5,'IT105-U2','Data Structures',3),(5,'IT105-U3','File Handling',3),(5,'IT105-U4','Libraries',3);
-- BS-101
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(6,'BS101-U1','Management Functions',3),(6,'BS101-U2','Organisational Behaviour',3),(6,'BS101-U3','Business Ethics',3);
-- BS-102
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(7,'BS102-U1','Double-Entry Bookkeeping',3),(7,'BS102-U2','Trial Balance',3),(7,'BS102-U3','Financial Statements',3);
-- BS-103
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(8,'BS103-U1','Idea Generation',3),(8,'BS103-U2','Business Plan',3),(8,'BS103-U3','Funding',3);
-- BS-104
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(9,'BS104-U1','Market Research',3),(9,'BS104-U2','Marketing Mix',3),(9,'BS104-U3','Promotion',3);
-- BS-105
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(10,'BS105-U1','Recruitment',3),(10,'BS105-U2','Training',3),(10,'BS105-U3','Performance',3);
-- DM-101
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(11,'DM101-U1','Design Principles',3),(11,'DM101-U2','Vector Basics',3),(11,'DM101-U3','Raster Editing',3);
-- DM-102
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(12,'DM102-U1','Camera Basics',3),(12,'DM102-U2','Lighting',3),(12,'DM102-U3','Editing',3);
-- DM-103
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(13,'DM103-U1','Exposure',3),(13,'DM103-U2','Composition',3),(13,'DM103-U3','Post-Processing',3);
-- DM-104
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(14,'DM104-U1','Content Planning',3),(14,'DM104-U2','Community Management',3),(14,'DM104-U3','Analytics',3);
-- DM-105
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(15,'DM105-U1','Audience Research',3),(15,'DM105-U2','SEO Writing',3),(15,'DM105-U3','Copywriting',3);
-- LG-101
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(16,'LG101-U1','Grammar',3),(16,'LG101-U2','Business Writing',3),(16,'LG101-U3','Speaking',3);
-- LG-102
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(17,'LG102-U1','Composition',3),(17,'LG102-U2','Translation',3),(17,'LG102-U3','Literature',3);
-- LG-103
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(18,'LG103-U1','Pronunciation',3),(18,'LG103-U2','Vocabulary',3),(18,'LG103-U3','Conversation',3);
-- LG-104
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(19,'LG104-U1','Voice Projection',3),(19,'LG104-U2','Body Language',3),(19,'LG104-U3','Speech Writing',3);
-- LG-105
INSERT INTO course_units (course_id, unit_code, unit_title, credit_hours) VALUES
(20,'LG105-U1','Document Structure',3),(20,'LG105-U2','Technical Style',3),(20,'LG105-U3','Reports',3);

-- ============================================================
-- SEED: gallery + a couple of public notes
-- ============================================================
INSERT INTO gallery (title, description, image_url, category, display_order) VALUES
('Computer Laboratory','Modern computing facility','https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800&q=80','facility',1),
('Study Group','Students working together','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800&q=80','activity',2),
('Library','Quiet reading space','https://images.unsplash.com/photo-1521587760476-6c12a4b040da?w=800&q=80','facility',3);


-- Unit-level enrollments table
CREATE TABLE IF NOT EXISTS unit_enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    unit_id INT NOT NULL,
    enrolled_by INT DEFAULT NULL,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'approved',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_unit_enroll (user_id, unit_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (unit_id) REFERENCES course_units(id) ON DELETE CASCADE,
    FOREIGN KEY (enrolled_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;