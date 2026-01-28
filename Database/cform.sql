-- SQL query to create the student_data table
CREATE TABLE student_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    smartcardID VARCHAR(50),
    rollno VARCHAR(20),
    session VARCHAR(20),
    enroll VARCHAR(20),
    course_category VARCHAR(50),
    course_name VARCHAR(50),
    student_name VARCHAR(100),
    dob DATE,
    father_name VARCHAR(100),
    mother_name VARCHAR(100),
    guardian_name VARCHAR(100),
    address VARCHAR(255),
    phone_number VARCHAR(15),
    residential_state VARCHAR(50),
    language VARCHAR(50),
    current_class VARCHAR(50),
    hostel_name VARCHAR(50),
    student_mobile_number VARCHAR(15),
    student_aadhaar_number VARCHAR(20),
    student_email VARCHAR(100)
);

-- SQL query to create the exam_data table
CREATE TABLE exam_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sid VARCHAR(50),
    examination VARCHAR(50),
    board VARCHAR(50),
    subject VARCHAR(100),
    year INT,
    marks_obtained INT,
    total_marks INT
);

-- Insert additional dummy data into the student_data table
INSERT INTO student_data (smartcardID, rollno, session, enroll, course_category, course_name, student_name, dob, father_name, mother_name, guardian_name, address, phone_number, residential_state, language, current_class, hostel_name, student_mobile_number, student_aadhaar_number, student_email)
VALUES
('SCID003', 'RN003', 'Session2', 'EN003', 'Category3', 'Course3', 'Alice Doe', '1998-03-03', 'Alex Doe Sr.', 'Amanda Doe', 'Guardian Doe', 'Address3', '3456789012', 'State3', 'Language3', 'Class3', 'Hostel3', '8765432109', '456789012345', 'alice.doe@example.com'),
('SCID004', 'RN004', 'Session2', 'EN004', 'Category1', 'Course1', 'Bob Doe', '1997-04-04', 'Bob Doe Sr.', 'Bonnie Doe', 'Guardian Doe', 'Address4', '5678901234', 'State4', 'Language4', 'Class4', 'Hostel4', '7654321098', '567890123456', 'bob.doe@example.com'),
('SCID005', 'RN005', 'Session3', 'EN005', 'Category2', 'Course2', 'Charlie Doe', '1996-05-05', 'Charlie Doe Sr.', 'Catherine Doe', 'Guardian Doe', 'Address5', '6789012345', 'State5', 'Language5', 'Class5', 'Hostel5', '6543210987', '678901234567', 'charlie.doe@example.com'),
('SCID006', 'RN006', 'Session3', 'EN006', 'Category3', 'Course3', 'David Doe', '1995-06-06', 'David Doe Sr.', 'Diana Doe', 'Guardian Doe', 'Address6', '7890123456', 'State6', 'Language6', 'Class6', 'Hostel6', '5432109876', '789012345678', 'david.doe@example.com'),
('SCID007', 'RN007', 'Session4', 'EN007', 'Category1', 'Course1', 'Eva Doe', '1994-07-07', 'Eva Doe Sr.', 'Edward Doe', 'Guardian Doe', 'Address7', '8901234567', 'State7', 'Language7', 'Class7', 'Hostel7', '4321098765', '890123456789', 'eva.doe@example.com');

-- Insert additional dummy data into the exam_data table
INSERT INTO exam_data (sid, examination, board, subject, year, marks_obtained, total_marks)
VALUES
('SCID003', 'Secondary/High School', 'Board3', 'Subject3', 2014, 92, 100),
('SCID003', 'Intermediate/10+2', 'Board4', 'Subject4', 2016, 88, 100),
('SCID003', 'Graduation', 'University3', 'Subject5', 2019, 75, 100),
('SCID003', 'Post Graduation', 'University4', 'Subject1', 2021, 85, 100),
('SCID003', 'Certificate/Diploma', 'Institute2', 'Subject2', 2022, 98, 100),
('SCID004', 'Secondary/High School', 'Board1', 'Subject1', 2013, 80, 100),
('SCID004', 'Intermediate/10+2', 'Board2', 'Subject2', 2015, 72, 100),
('SCID004', 'Graduation', 'University1', 'Subject3', 2018, 89, 100),
('SCID004', 'Post Graduation', 'University2', 'Subject4', 2020, 78, 100),
('SCID004', 'Certificate/Diploma', 'Institute1', 'Subject5', 2021, 94, 100),
('SCID005', 'Secondary/High School', 'Board3', 'Subject3', 2012, 95, 100),
('SCID005', 'Intermediate/10+2', 'Board4', 'Subject4', 2014, 86, 100),
('SCID005', 'Graduation', 'University3', 'Subject5', 2017, 91, 100),
('SCID005', 'Post Graduation', 'University4', 'Subject1', 2019, 79, 100),
('SCID005', 'Certificate/Diploma', 'Institute2', 'Subject2', 2020, 88, 100),
('SCID006', 'Secondary/High School', 'Board1', 'Subject1', 2011, 78, 100),
('SCID006', 'Intermediate/10+2', 'Board2', 'Subject2', 2013, 90, 100),
('SCID006', 'Graduation', 'University1', 'Subject3', 2016, 82, 100),
('SCID006', 'Post Graduation', 'University2', 'Subject4', 2018, 96, 100),
('SCID006', 'Certificate/Diploma', 'Institute1', 'Subject5', 2019, 87, 100),
('SCID007', 'Secondary/High School', 'Board3', 'Subject3', 2010, 85, 100),
('SCID007', 'Intermediate/10+2', 'Board4', 'Subject4', 2012, 94, 100),
('SCID007', 'Graduation', 'University3', 'Subject5', 2015, 80, 100),
('SCID007', 'Post Graduation', 'University4', 'Subject1', 2017, 92, 100),
('SCID007', 'Certificate/Diploma', 'Institute2', 'Subject2', 2018, 89, 100);

