CREATE DATABASE IF NOT EXISTS techacademy_db

  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE techacademy_db;


CREATE TABLE IF NOT EXISTS students (

    id INT AUTO_INCREMENT PRIMARY KEY,

    student_name VARCHAR(120) NOT NULL,

    dob DATE NOT NULL,

    phone VARCHAR(25) NOT NULL,

    email VARCHAR(190) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS course_registrations (

    id INT AUTO_INCREMENT PRIMARY KEY,

    student_id INT NOT NULL,

    course_name VARCHAR(150) NOT NULL,

    status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_student_course (student_id, course_name),

    CONSTRAINT fk_registration_student FOREIGN KEY (student_id)

        REFERENCES students(id) ON DELETE CASCADE

) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS contact_messages (

    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(120) NOT NULL,

    email VARCHAR(190) NOT NULL,

    subject VARCHAR(190) NOT NULL,

    message TEXT NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

) ENGINE=InnoDB;