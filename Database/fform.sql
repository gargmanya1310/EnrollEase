-- SQL query to create the five_fold table
CREATE TABLE five_fold (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(50),
    semester VARCHAR(50),
    smart_card_id VARCHAR(50),
    enrollment_no VARCHAR(50),
    roll_no VARCHAR(50),
    student_name VARCHAR(100),
    father_name VARCHAR(100),
    mother_name VARCHAR(100),
    mobile_no VARCHAR(15),
    activity_name VARCHAR(255)
);

-- SQL query to insert 10 dummy data records
INSERT INTO five_fold (class_name, semester, smart_card_id, enrollment_no, roll_no, student_name, father_name, mother_name, mobile_no, activity_name)
VALUES
('Class A', 'Semester 1', 'SCID001', 'EN001', 'RN001', 'John Doe', 'John Doe Sr.', 'Jane Doe', '1234567890', 'Activity 1, Activity 2'),
('Class B', 'Semester 2', 'SCID002', 'EN002', 'RN002', 'Jane Doe', 'James Doe Sr.', 'Janice Doe', '9876543210', 'Activity 3, Activity 4'),
('Class C', 'Semester 1', 'SCID003', 'EN003', 'RN003', 'Bob Johnson', 'Bob Johnson Sr.', 'Barbara Johnson', '5551234567', 'Activity 5, Activity 6'),
('Class A', 'Semester 2', 'SCID004', 'EN004', 'RN004', 'Alice Smith', 'John Smith Sr.', 'Anna Smith', '9879876543', 'Activity 7, Activity 8'),
('Class B', 'Semester 1', 'SCID005', 'EN005', 'RN005', 'Charlie Brown', 'Charlie Brown Sr.', 'Christine Brown', '1112223333', 'Activity 9, Activity 10'),
('Class C', 'Semester 2', 'SCID006', 'EN006', 'RN006', 'Eve Williams', 'Edward Williams Sr.', 'Eva Williams', '4445556666', 'Activity 1, Activity 2, Activity 3'),
('Class A', 'Semester 1', 'SCID007', 'EN007', 'RN007', 'Frank Martin', 'Frank Martin Sr.', 'Fiona Martin', '7778889999', 'Activity 4, Activity 5, Activity 6'),
('Class B', 'Semester 2', 'SCID008', 'EN008', 'RN008', 'Grace Turner', 'George Turner Sr.', 'Gina Turner', '2223334444', 'Activity 7, Activity 8, Activity 9'),
('Class C', 'Semester 1', 'SCID009', 'EN009', 'RN009', 'Henry Davis', 'Henry Davis Sr.', 'Helen Davis', '9990001111', 'Activity 10, Activity 1, Activity 2'),
('Class A', 'Semester 2', 'SCID010', 'EN010', 'RN010', 'Ivy White', 'Ivan White Sr.', 'Isabel White', '6667778888', 'Activity 3, Activity 4, Activity 5');
