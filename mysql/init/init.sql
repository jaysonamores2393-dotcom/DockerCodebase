-- =====================================================================
-- MAIN SYSTEM DATABASE: enrollment_db
-- =====================================================================
CREATE DATABASE IF NOT EXISTS enrollment_db;
USE enrollment_db;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    year_level VARCHAR(20) NOT NULL,
    course_id INT NOT NULL,          -- comes from the Microservice's course list
    course_name VARCHAR(150) NOT NULL, -- cached label from the API at time of enrollment
    date_enrolled DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (first_name, last_name, email, year_level, course_id, course_name, date_enrolled) VALUES
('Juan', 'Dela Cruz', 'juan.delacruz@example.com', '1st Year', 1, 'BS Computer Science', '2026-06-01'),
('Maria', 'Santos', 'maria.santos@example.com', '2nd Year', 2, 'BS Information Technology', '2025-06-05');

-- =====================================================================
-- MICROSERVICE DATABASE: course_db
-- =====================================================================
CREATE DATABASE IF NOT EXISTS course_db;
USE course_db;

CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL,
    course_name VARCHAR(150) NOT NULL,
    department VARCHAR(100) NOT NULL
);

INSERT INTO courses (course_code, course_name, department) VALUES
('BSCS', 'BS Computer Science', 'College of Computing'),
('BSIT', 'BS Information Technology', 'College of Computing'),
('BSCE', 'BS Civil Engineering', 'College of Engineering'),
('BSN',  'BS Nursing', 'College of Health Sciences'),
('BSBA', 'BS Business Administration', 'College of Business');

-- =====================================================================
-- GRANT PRIVILEGES to the app user on BOTH databases
-- =====================================================================
GRANT ALL PRIVILEGES ON enrollment_db.* TO 'appuser'@'%';
GRANT ALL PRIVILEGES ON course_db.* TO 'appuser'@'%';
FLUSH PRIVILEGES;
