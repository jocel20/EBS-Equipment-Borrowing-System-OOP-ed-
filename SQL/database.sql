-- Create the database
CREATE DATABASE borrow_system;
USE borrow_system;

-- Create year_level table
CREATE TABLE year_level (
    yearlevel_id INT PRIMARY KEY AUTO_INCREMENT,
    year_level VARCHAR(20) NOT NULL
);

-- Create course table
CREATE TABLE course (
    course_id INT PRIMARY KEY AUTO_INCREMENT,
    course_name VARCHAR(100) NOT NULL
);

-- Create role table
CREATE TABLE role (
    role_id INT PRIMARY KEY AUTO_INCREMENT,
    roles VARCHAR(50) NOT NULL
);

-- Create user table with foreign keys for year_level, course, and role
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    id_number VARCHAR(20) NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    middle_name VARCHAR(100),
    last_name VARCHAR(100) NOT NULL,
    yearlevel_id INT,
    course_id INT,
    role_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (yearlevel_id) REFERENCES year_level(yearlevel_id),
    FOREIGN KEY (course_id) REFERENCES course(course_id),
    FOREIGN KEY (role_id) REFERENCES role(role_id)
);

-- Create login table with foreign key reference to user
CREATE TABLE login (
    login_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    password VARCHAR(255) NOT NULL,
    login_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    logout_time TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- Create status table
CREATE TABLE status (
    status_id INT PRIMARY KEY AUTO_INCREMENT,
    status VARCHAR(50) NOT NULL
);

-- Create borrow_request table with foreign keys to user and status
CREATE TABLE borrow_request (
    request_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    status_id INT,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    coordinator_seen TINYINT(1) DEFAULT 0,
    director_seen TINYINT(1) DEFAULT 0,
    note_text TEXT,
    request_date DATE,
    decision_date DATE,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (status_id) REFERENCES status(status_id)
);

-- insert notes in borrow_request table
ALTER TABLE borrow_request ADD COLUMN note_text TEXT;

-- Create notifications table
CREATE TABLE notifications (
    notification_id INT PRIMARY KEY AUTO_INCREMENT,
    request_id INT NOT NULL,
    message VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(50) NOT NULL,
    FOREIGN KEY (request_id) REFERENCES borrow_request(request_id)
);

CREATE TABLE notes (
    note_id INT PRIMARY KEY AUTO_INCREMENT,
    request_id INT NOT NULL,
    note_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES borrow_request(request_id)
);


INSERT INTO status (status) VALUES ('pending'), ('approved'), ('returned');

-- Sample insertions for role table (Student, IT Coordinator, Director, IT Staff)
INSERT INTO role (roles) VALUES ('Student'), ('IT Coordinator'), ('Director'), ('IT Staff');

-- Sample insertions for year_level table
INSERT INTO year_level (year_level) VALUES ('1st Year'), ('2nd Year'), ('3rd Year'), ('4th Year');

-- Sample insertions for course table
INSERT INTO course (course_name) VALUES ('BSIT'), ('BSMB'), ('BSEd');