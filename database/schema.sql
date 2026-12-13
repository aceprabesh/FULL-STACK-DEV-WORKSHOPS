-- 5CS045 Week 3 Workshop: StudyNest Database Schema & Sample Data
-- Target DBMS: MySQL / MariaDB (phpMyAdmin)
-- Note: Open your own student database in phpMyAdmin before running this script.

-- Drop in reverse dependency order so the script can be re-run cleanly
DROP VIEW IF EXISTS course_resources_view;
DROP TABLE IF EXISTS resources;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS levels;

-- 1. Levels table (3NF: separates level details from courses)
CREATE TABLE levels (
  level_id INT AUTO_INCREMENT PRIMARY KEY,
  level_name VARCHAR(50) NOT NULL UNIQUE,
  level_description VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Courses table (matches StudyNest Week 2 courses)
CREATE TABLE courses (
  course_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  image_path VARCHAR(255) NOT NULL,
  image_alt VARCHAR(255) NOT NULL,
  duration_weeks INT NOT NULL,
  level_id INT NOT NULL,
  CONSTRAINT fk_courses_level
    FOREIGN KEY (level_id) REFERENCES levels(level_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Resources table (related to courses via course_id foreign key)
CREATE TABLE resources (
  resource_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  resource_type VARCHAR(50) NOT NULL,
  description TEXT NOT NULL,
  course_id INT NOT NULL,
  CONSTRAINT fk_resources_course
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample data into levels
INSERT INTO levels (level_id, level_name, level_description) VALUES
  (1, 'Beginner', 'Introductory modules requiring no prior background.'),
  (2, 'Intermediate', 'Core modules building on foundational computing concepts.'),
  (3, 'Advanced', 'Specialized modules for upper-level study.');

-- Insert sample data into courses
-- Note: Course 4 (Networking) intentionally has no resources yet to demonstrate INNER JOIN vs LEFT JOIN.
INSERT INTO courses (course_id, title, description, image_path, image_alt, duration_weeks, level_id) VALUES
  (1, 'Web Development', 'HTML, CSS and JavaScript from the ground up.', 'images/laptop.jpg', 'Student typing code on a laptop', 6, 1),
  (2, 'Mathematics', 'Algebra, calculus and statistics.', 'images/book.jpg', 'Open mathematics textbook on a desk', 5, 1),
  (3, 'Database Systems', 'SQL, normalisation and design.', 'images/library.jpg', 'Bookshelves in a university library', 4, 2),
  (4, 'Networking', 'How data moves across the internet.', 'images/laptop.jpg', 'Laptop set up for network study', 4, 2);

-- Insert sample data into resources
INSERT INTO resources (resource_id, title, resource_type, description, course_id) VALUES
  (1, 'Semantic HTML & Flexbox Guide', 'Lecture Notes', 'Weekly notes covering semantic tags, Flexbox, and CSS Grid.', 1),
  (2, 'Responsive Portfolio Lab', 'Practice Exercises', 'Hands-on exercises to test responsive layouts across mobile and desktop.', 1),
  (3, 'Study Tip Video', 'Video', 'Short video walkthrough on effective weekly study habits.', 1),
  (4, 'Calculus & Algebra Formula Sheet', 'Lecture Notes', 'Key derivatives, integrals, and algebraic identities for exam prep.', 2),
  (5, 'Probability Practice Set', 'Practice Exercises', 'Worked problems covering distributions and basic statistics.', 2),
  (6, 'ER Diagrams & 3NF Workbook', 'Lecture Notes', 'Step-by-step guide to 1NF, 2NF, 3NF, and foreign key relationships.', 3);
