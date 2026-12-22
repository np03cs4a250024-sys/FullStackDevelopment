-- Run in phpMyAdmin > SQL tab.
-- WARNING: this removes an older Course table (for example one made from my first answer).
DROP TABLE IF EXISTS Course;

CREATE TABLE Course (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    CourseTitle VARCHAR(150) NOT NULL,
    CourseDescription VARCHAR(500) NOT NULL,
    CourseCategory VARCHAR(50) NOT NULL,
    CourseLink VARCHAR(255) NOT NULL,
    CourseImage VARCHAR(255) NULL,
    CourseAlt VARCHAR(150) NULL
);

-- Inserted in reverse so the newest-first list shows your original order.
INSERT INTO Course (CourseTitle, CourseDescription, CourseCategory, CourseLink, CourseImage, CourseAlt) VALUES
('Flexbox Practice', 'Learn CSS Flexbox properties through interactive puzzles and activities.', 'Practice', 'https://flexboxfroggy.com/', 'images/froggy.png', 'A frog sitting on a lily pad'),
('Study Skills', 'Improve time management, concentration, note-taking and exam preparation.', 'Study', 'https://www.khanacademy.org/', 'images/study.jpg', 'Books and study materials on a desk'),
('Web Development', 'Understand HTML, CSS and website development to create modern websites.', 'Web Design', 'https://www.w3schools.com/html/', 'images/webdesign.jpg', 'Web design workspace with computer'),
('Programming Fundamentals', 'Learn programming concepts, problem-solving, variables, loops and functions.', 'Programming', 'https://www.w3schools.com/python/', 'images/programming.jpg', 'Computer programming on a laptop');
