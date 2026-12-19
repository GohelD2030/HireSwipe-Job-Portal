CREATE DATABASE IF NOT EXISTS hireswipe_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hireswipe_db;
CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY, email VARCHAR(190) NOT NULL UNIQUE, phone VARCHAR(20) NOT NULL,
 password_hash VARCHAR(255) NOT NULL, first_name VARCHAR(100), last_name VARCHAR(100),
 active_role ENUM('employer','jobseeker') DEFAULT 'jobseeker', notifications_enabled TINYINT(1) DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
CREATE TABLE employers (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL UNIQUE, company_name VARCHAR(255) NOT NULL,
 contact_number VARCHAR(20), company_email VARCHAR(190), address TEXT, latitude DECIMAL(10,7), longitude DECIMAL(10,7),
 industry VARCHAR(150), position VARCHAR(255), employment_type VARCHAR(40), salary DECIMAL(12,2), job_detail TEXT, logo VARCHAR(255),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE TABLE job_seekers (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL UNIQUE, name VARCHAR(255) NOT NULL, age INT NOT NULL,
 address TEXT, latitude DECIMAL(10,7), longitude DECIMAL(10,7), nationality VARCHAR(100), qualification VARCHAR(255),
 tickets JSON, experience INT DEFAULT 0, expected_salary DECIMAL(12,2), employment_type VARCHAR(40),
 industries JSON, profile_picture VARCHAR(255), cv_file VARCHAR(255), cv_name VARCHAR(255), about TEXT, work_type VARCHAR(40),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE TABLE jobs (
 id INT AUTO_INCREMENT PRIMARY KEY, employer_id INT NOT NULL, title VARCHAR(255) NOT NULL, description TEXT,
 employment_type VARCHAR(40), experience_required INT DEFAULT 0, salary DECIMAL(12,2), address TEXT,
 latitude DECIMAL(10,7), longitude DECIMAL(10,7), job_type VARCHAR(40), workplace_type VARCHAR(40),
 is_deleted TINYINT(1) DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(employer_id) REFERENCES employers(id)
);
CREATE TABLE job_actions (
 id INT AUTO_INCREMENT PRIMARY KEY, job_seeker_id INT NOT NULL, job_id INT NOT NULL,
 action ENUM('interest','reject','apply') NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY unique_job_action(job_seeker_id,job_id), FOREIGN KEY(job_seeker_id) REFERENCES job_seekers(id),
 FOREIGN KEY(job_id) REFERENCES jobs(id)
);
CREATE TABLE invitations (
 id INT AUTO_INCREMENT PRIMARY KEY, employer_id INT NOT NULL, job_seeker_id INT NOT NULL, job_id INT NOT NULL,
 status ENUM('pending','accepted','declined') DEFAULT 'pending', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY unique_invite(employer_id,job_seeker_id,job_id),
 FOREIGN KEY(employer_id) REFERENCES employers(id), FOREIGN KEY(job_seeker_id) REFERENCES job_seekers(id), FOREIGN KEY(job_id) REFERENCES jobs(id)
);
CREATE TABLE interviews (
 id INT AUTO_INCREMENT PRIMARY KEY, employer_id INT NOT NULL, job_seeker_id INT NOT NULL, job_id INT NOT NULL,
 video_link VARCHAR(500) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(employer_id) REFERENCES employers(id), FOREIGN KEY(job_seeker_id) REFERENCES job_seekers(id), FOREIGN KEY(job_id) REFERENCES jobs(id)
);
CREATE TABLE notifications (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, role VARCHAR(30), title VARCHAR(255), message TEXT,
 type VARCHAR(50), is_read TINYINT(1) DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE TABLE subscriptions (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, plan ENUM('trial','monthly','quarterly','yearly') NOT NULL,
 start_date DATE NOT NULL, end_date DATE NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);


-- DEMO DATA (local testing only)
-- Both demo accounts use password: HireSwipe@123
INSERT INTO users (id,email,phone,password_hash,first_name,last_name,active_role) VALUES
(1,'employer.demo@hireswipe.local','9999999901','$2y$12$XhR6qPOaQkNJlDZQfXsgyOwpW5oLGgV4au6jZaOiwZ.6e8W15Ukzm','Demo','Employer','employer'),
(2,'jobseeker.demo@hireswipe.local','9999999902','$2y$12$XhR6qPOaQkNJlDZQfXsgyOwpW5oLGgV4au6jZaOiwZ.6e8W15Ukzm','Demo','Candidate','jobseeker');

INSERT INTO employers (id,user_id,company_name,contact_number,company_email,address,industry,position,employment_type,salary,job_detail) VALUES
(1,1,'HireSwipe Demo Technologies','9999999901','employer.demo@hireswipe.local','Ahmedabad, Gujarat, India','Information Technology','HR Manager','Full time',35000,'A sample technology company profile for demonstrating the HireSwipe workflow.');

INSERT INTO job_seekers (id,user_id,name,age,address,nationality,qualification,tickets,experience,expected_salary,employment_type,industries,about,work_type) VALUES
(1,2,'Demo Candidate',22,'Ahmedabad, Gujarat, India','Indian','MCA','["Basic Computer Certificate"]',1,25000,'Full time','["Information Technology"]','Sample profile for testing applications and employer invitations.','Hybrid');

INSERT INTO jobs (id,employer_id,title,description,employment_type,experience_required,salary,address,job_type,workplace_type) VALUES
(1,1,'Junior PHP Developer','Assist with PHP and MySQL web application development.','Full time',0,25000,'Ahmedabad, Gujarat, India','Permanent','Hybrid'),
(2,1,'Web Development Intern','Support the team with HTML, CSS, JavaScript and PHP tasks.','Internship',0,12000,'Ahmedabad, Gujarat, India','Internship','On-site');
