
-- Create activity categories table
CREATE TABLE activity_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL
);

-- Insert sample data into activity categories table
INSERT INTO activity_categories (name) VALUES
('Aesthetic Education'),
('Physical Education'),
('Practical Education'),
('Moral Education (Compulsory All Students)');

-- Create activities table
CREATE TABLE activities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    category_id INT NOT NULL,
    FOREIGN KEY (category_id) REFERENCES activity_categories(id)
);

-- Insert sample data into activities table
INSERT INTO activities (name, location, category_id) VALUES
('Classical Dance (Bharatnatyam/kathak/Manipuri)', 'Dance Studio', 1),
('Folk Dance', 'Dance Studio', 1),
('Creative Art', 'Art Room', 1),
('Music-Instrumental(guitar/Orchestra/Sarod/Sitar/Tabla/Violin)
Music-Vocal', 'Music Room', 1),
('Theatre', 'Theatre Hall', 1),
('Aerobics', 'Gymnasium', 2),
('Archery', 'Sports Complex', 2),
('Athletics', 'Sports Complex', 2),
('Badminton', 'Sports Complex', 2),
('Basketball', 'Sports Complex', 2),
('Cricket', 'Sports Complex', 2),
('Equestrian', 'Sports Complex', 2),
('Football', 'Sports Complex', 2),
('Gymnastics', 'Gymnasium', 2),
('Handball', 'Sports Complex', 2),
('Hockey', 'Sports Complex', 2),
('Martial Arts', 'Gymnasium', 2),
('Kabaddi', 'Sports Complex', 2),
('Kho-kho', 'Sports Complex', 2),
('Net Ball', 'Sports Complex', 2),
('Rope Mallakhamb', 'Sports Complex', 2),
('Shooting', 'Shooting Range', 2),
('Soft Ball', 'Sports Complex', 2),
('Swimming', 'Swimming Pool', 2),
('Table Tennis', 'Sports Complex', 2),
('Tennis', 'Sports Complex', 2),
('Throw Ball', 'Sports Complex', 2),
('Volley Ball', 'Sports Complex', 2),
('Weight Training', 'Gymnasium', 2),
('Yoga', 'Yoga Room', 2),
('Combative Sports', 'Sports Complex', 2),
('Banasthali Sewa Dal (BSD)', 'Campus', 2),
('National Service Scheme (NSS)', 'Campus', 2),
('National Cadet Corps (NCC)', 'Campus', 2),
('Art and Craft with Ornamental Design(2D and 3D)', 'Art Room', 3),
('Art and Craft with Ornamental Design(Ropes)', 'Art Room', 3),
('Art and Craft with Fabrics', 'Art Room', 3),
('Art and Design Methods', 'Art Room', 3),
('Design for Commercially Profitable Project', 'Design Studio', 3),
('Digital Art Lab', 'Digital Art Lab', 3),
('Fabric Construction in Textile', 'Textile Lab', 3),
('Hand Embroidery', 'Art Room', 3),
('Extension Programs for Women Empowerment', 'Campus', 3),
('FM Radio', 'Radio Studio', 3),
('Informal Education', 'Campus', 3),
('Nutri Gardening and Post Harvest value Addition', 'Campus', 3),
('Jewellery Design', 'Design Studio', 3),
('Modernization of Ancient Art by Block Printing', 'Art Room', 3),
('Photography Lab', 'Photography Lab', 3),
('Soft Material Studies Lab', 'Textile Lab', 3),
('Stencil Printing', 'Art Room', 3),
('Surface Ornamentation', 'Art Room', 3),
('Woven Design', 'Textile Lab', 3),
('Yam Craft', 'Art Room', 3),
('Banasthali Campus Ethics --- Compliance of Vidyapith Rules and
Wearing of Khadi, Discipline, Participation in National and Cultural
Festival, Participation in various Activities of the Vidyapith, Social
Behavior, etc.', 'Campus', 4);