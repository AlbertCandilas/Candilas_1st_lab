CREATE DATABASE IF NOT EXISTS student_record;
USE student_record;
 
CREATE TABLE IF NOT EXISTS students (
  student_id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  course VARCHAR(150) NOT NULL
);
 
Create
INSERT INTO students (student_id, full_name, email, course)
VALUES ('554902', 'Alexander A. Saberon', 'alexander09@gmail.com', 'BSIT');


SELECT * FROM students ORDER BY student_id DESC;


UPDATE students
SET full_name = '$full_name', email = '$email', course = '$course'
WHERE student_id = '$id';


DELETE FROM students
WHERE student_id = '$id';





