

-- Table definition for departments
CREATE TABLE departments (
    department_id INT AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(255) NOT NULL
);

-- Insert statements for departments
INSERT INTO departments (department_name) VALUES
('Computer Science'),
('Crafts'),
('Languages'),
('Dance'),
('Music'),
('Others');

-- Create the courses table
CREATE TABLE courses (
    course_id INT PRIMARY KEY AUTO_INCREMENT,
    course_name VARCHAR(255),
    course_fees DECIMAL(10, 2),
    department_id INT
);

-- Insert course data into the courses table
INSERT INTO courses (course_name, course_fees, department_id) VALUES
('Certificate in Computer Programming & Application', 5500.00, 1),
('Diploma in Internet and Web Application', 5500.00, 1),
('Diploma in .NET (ASP,C#,AJAX)', 5500.00, 1),
('Advance Diploma in Networking (on line)(CCNA,CISCO)', 5500.00, 1),
('Application Development with Android', 2500.00, 1),
('Certificate Course in Python Programming', 2500.00, 1),
('Certificate in Statistical Techniques & Applications', 5500.00, 1),
('Certificate in Actuarial Science', 5500.00, 1),
('Diploma in Actuarial Science', 5500.00, 1),
('Diploma in Medical Image Processing', 5500.00, 1),
('Advance Diploma in Medical Image Processing', 5500.00, 1),
('Craft Certificate in Shibori (Tie & Dye )', 1200.00, 2),
('Craft Certificate in Batik (Dyeing & Painting)', 1200.00, 2),
('Craft Certificate in Surface Ornamentations', 1200.00, 2),
('Craft Certificate in Block Printing', 1200.00, 2),
('Craft Certificate in Macrame & Knotting', 1200.00, 2),
('Certificate Course in French', 1200.00, 3),
('Diploma Course in French', 1200.00, 3),
('Advanced Diploma Course in French', 1200.00, 3),
('Certificate Course in German', 1200.00, 3),
('Diploma Course in German', 1200.00, 3),
('Advanced Diploma Course in German', 1200.00, 3),
('Certificate Course in English Conversation & Personality
Development(Elementary)', 1200.00, 3),
('Certificate Course in German Conversation(Elementary)', 1200.00, 3),
('Certificate Course in German Conversation(Advanced)', 1200.00, 3),
('Certificate Course in Sanskrit', 1200.00, 3),
('Diploma Course in Sanskrit', 1200.00, 3),
('Advanced Diploma Course in Sanskrit', 1200.00, 3),
('Shastri - 1 year', 1200.00, 3),
('Shastri - 2 year', 1200.00, 3),
('Shastri - 3 year', 1200.00, 3),
('Prathama', 1200.00, 4),
('Madhayma', 1200.00, 4),
('Uttama Part-1', 1200.00, 4),
('Uttama Part-2', 1200.00, 4),
('Uttama Part-3', 1200.00, 4),
('Nishnat Part-1', 1200.00, 4),
('Nishnat Part-2', 1200.00, 4),
('Nishnat Part-3', 1200.00, 4),
('Prathama (Vocal)', 1200.00, 5),
('Prathama (Instrument)', 1200.00, 5),
('Madhayma (Vocal)', 1200.00, 5),
('Madhayma (Instrument)', 1200.00, 5),
('Visharad Part-1(Vocal)', 1200.00, 5),
('Visharad Part-1(Instrument)', 1200.00, 5),
('Visharad Part-2(Vocal)', 1200.00, 5),
('Visharad Part-2(Instrument)', 1200.00, 5),
('Visharad Part-3(Vocal)', 1200.00, 5),
('Visharad Part-3(Instrument)', 1200.00, 5),
('Diploma in Audio Engineering', 5500.00, 6),
('Diploma in Broadcast Journalism (Radio)', 5500.00, 6),
('Certificate Course in Radio Production (RJing & Anchoring)', 5500.00, 6),
('Diploma in Advertising and Public Relations', 5500.00, 6),
('P.G Diploma in Women and Human Rights', 1200.00, 6);