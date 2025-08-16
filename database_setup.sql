-- Create the database if it doesn't exist
CREATE DATABASE IF NOT EXISTS olympiad_bd;

-- Use the database
USE olympiad_bd;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create events table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    subject VARCHAR(100) NOT NULL,
    grade_level VARCHAR(50) NOT NULL,
    event_date DATE NOT NULL,
    registration_deadline DATE NOT NULL,
    fee DECIMAL(10, 2) DEFAULT 0.00,
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create participants table
CREATE TABLE IF NOT EXISTS participants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    school VARCHAR(255) NOT NULL,
    grade VARCHAR(50) NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    payment_status ENUM('unpaid', 'paid') DEFAULT 'unpaid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

-- Create results table
CREATE TABLE IF NOT EXISTS results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    participant_id INT NOT NULL,
    score DECIMAL(10, 2) DEFAULT 0.00,
    rank INT,
    certificate_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
);

-- Create testimonials table
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    content TEXT NOT NULL,
    is_approved BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

-- Insert sample admin user (password: admin123)
INSERT INTO users (name, email, phone, password, role) VALUES
('Admin User', 'admin@olympiadbd.com', '+8801712345678', '$2y$10$6J5J6.u9z2HyVXJ3Qm5Qr.YHjrZqB.o1y5GwrqWbvWMZYlcW5Hn8q', 'admin');

-- Insert sample regular user (password: user123)
INSERT INTO users (name, email, phone, password, role) VALUES
('Test User', 'user@olympiadbd.com', '+8801712345679', '$2y$10$YHjrZqB.o1y5GwrqWbvWMZYlcW5Hn8q6J5J6.u9z2HyVXJ3Qm5Qr', 'user');
-- Note: The password hash above is for 'password'

-- Insert sample events
INSERT INTO events (title, description, subject, grade_level, event_date, registration_deadline, fee, status) VALUES
('National Mathematics Olympiad', 'Annual mathematics competition for high school students across Bangladesh.', 'Mathematics', '9-10', '2024-03-15', '2024-03-01', 500.00, 'upcoming'),
('Physics Challenge', 'Test your knowledge of physics concepts and problem-solving skills.', 'Physics', '11-12', '2024-03-22', '2024-03-08', 600.00, 'upcoming'),
('Junior Science Competition', 'A fun and educational competition for junior high students.', 'General Science', '6-8', '2024-04-05', '2024-03-20', 400.00, 'upcoming');