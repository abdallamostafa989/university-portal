CREATE DATABASE IF NOT EXISTS csu_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE csu_portal;

CREATE TABLE students (
  id VARCHAR(12) PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  username VARCHAR(60) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL,
  password_hash CHAR(64) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
  id VARCHAR(8) PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  username VARCHAR(60) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL,
  password_hash CHAR(64) NOT NULL,
  role VARCHAR(80) NOT NULL
);

CREATE TABLE courses (
  id VARCHAR(10) PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  credits INT NOT NULL DEFAULT 3,
  doctor VARCHAR(120) NOT NULL,
  schedule VARCHAR(120) NOT NULL,
  hall VARCHAR(40) NOT NULL,
  book_available TINYINT(1) NOT NULL DEFAULT 1,
  sheet_available TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id VARCHAR(12) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  method VARCHAR(40) NOT NULL,
  reference VARCHAR(40) NOT NULL UNIQUE,
  status ENUM('pending','confirmed') NOT NULL DEFAULT 'pending',
  paid_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  confirmed_at TIMESTAMP NULL,
  confirmed_by VARCHAR(120) NULL,
  FOREIGN KEY (student_id) REFERENCES students(id)
);

CREATE TABLE registrations (
  student_id VARCHAR(12) NOT NULL,
  course_id VARCHAR(10) NOT NULL,
  registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (student_id, course_id),
  FOREIGN KEY (student_id) REFERENCES students(id),
  FOREIGN KEY (course_id) REFERENCES courses(id)
);

CREATE TABLE materials (
  student_id VARCHAR(12) NOT NULL,
  course_id VARCHAR(10) NOT NULL,
  choice ENUM('book','sheet') NULL,
  book_status ENUM('none','reserved') NOT NULL DEFAULT 'none',
  sheet_status ENUM('none','pending','approved','denied') NOT NULL DEFAULT 'none',
  sheet_decided_by VARCHAR(120) NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (student_id, course_id),
  FOREIGN KEY (student_id) REFERENCES students(id),
  FOREIGN KEY (course_id) REFERENCES courses(id)
);

CREATE TABLE activity (
  id INT AUTO_INCREMENT PRIMARY KEY,
  actor VARCHAR(120) NOT NULL,
  action VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (id, name, username, email, password_hash) VALUES
('2024030001', 'Abdalla Mostafa Gouda',  'abdalla.mostafa', 'abdalla.mostafa2024@gmail.com', SHA2('Abdalla@2024', 256)),
('2024030002', 'Omar Khaled Ibrahim',    'omar.khaled',     'omar.khaled2024@gmail.com',     SHA2('Omar@2024', 256)),
('2024030003', 'Youssef Ahmed Hassan',   'youssef.ahmed',   'youssef.ahmed2024@gmail.com',   SHA2('Youssef@2024', 256)),
('2024030004', 'Mariam Adel Fathy',      'mariam.adel',     'mariam.adel2024@gmail.com',     SHA2('Mariam@2024', 256)),
('2024030005', 'Sara Mahmoud Ali',       'sara.mahmoud',    'sara.mahmoud2024@gmail.com',    SHA2('Sara@2024', 256)),
('2024030006', 'Karim Tarek Saeed',      'karim.tarek',     'karim.tarek2024@gmail.com',     SHA2('Karim@2024', 256)),
('2024030007', 'Nour El-Din Mohamed',    'nour.eldin',      'nour.eldin2024@gmail.com',      SHA2('Nour@2024', 256)),
('2024030008', 'Habiba Samy Ragab',      'habiba.samy',     'habiba.samy2024@gmail.com',     SHA2('Habiba@2024', 256)),
('2024030009', 'Ziad Waleed Farouk',     'ziad.waleed',     'ziad.waleed2024@gmail.com',     SHA2('Ziad@2024', 256)),
('2024030010', 'Malak Hany Shawky',      'malak.hany',      'malak.hany2024@gmail.com',      SHA2('Malak@2024', 256));

INSERT INTO admins (id, name, username, email, password_hash, role) VALUES
('0300', 'Eng. Aya Samir',      'admin.0300', 'aya.samir.admin@csu.edu.eg',      SHA2('Admin@0300', 256), 'Finance Officer'),
('0301', 'Eng. Mostafa Nader',  'admin.0301', 'mostafa.nader.admin@csu.edu.eg',  SHA2('Admin@0301', 256), 'Library & Materials'),
('0302', 'Dr. Heba Lotfy',      'admin.0302', 'heba.lotfy.admin@csu.edu.eg',     SHA2('Admin@0302', 256), 'Student Affairs');

INSERT INTO courses (id, name, credits, doctor, schedule, hall) VALUES
('LOG201', 'Logic Design',          3, 'Dr. Hany El-Sayed',  'Sun & Tue · 10:00 - 11:30', 'Hall B2'),
('WEB202', 'Web Development',       3, 'Dr. Rana Fawzy',     'Mon & Wed · 12:00 - 13:30', 'Lab 4'),
('SWE203', 'Software Engineering',  3, 'Dr. Mona Abdelaziz', 'Sun & Wed · 08:30 - 10:00', 'Hall C1'),
('DB204',  'Database Systems',      3, 'Dr. Tamer Nabil',    'Tue & Thu · 10:00 - 11:30', 'Lab 2'),
('NET205', 'Computer Networks',     3, 'Dr. Khaled Mourad',  'Mon & Thu · 12:00 - 13:30', 'Lab 6');
