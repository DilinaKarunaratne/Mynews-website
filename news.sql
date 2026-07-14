-- ============================================
-- DATABASE: news_db
-- ============================================
CREATE DATABASE IF NOT EXISTS news_db;
USE news_db;

-- ============================================
-- TABLE: news (පුවත්)
-- ============================================
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    author VARCHAR(100),
    created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABLE: contacts (පණිවිඩ)
-- ============================================
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    submitted_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- SAMPLE DATA (Testing සඳහා)
-- ============================================
INSERT INTO news (title, content, author) VALUES 
('පළමු පුවත', 'මෙය අපගේ පළමු පුවතයි. මෙහි අන්තර්ගතය විස්තර කෙරේ.', 'Admin'),
('දෙවන පුවත', 'මෙය දෙවන පුවතයි. නවතම තොරතුරු මෙහි ඇත.', 'Admin'),
('තුන්වන පුවත', 'මෙය තුන්වන පුවතයි. වැදගත් ප්‍රකාශනයක් මෙයයි.', 'Editor');

-- View all news
SELECT * FROM news;

-- View all contacts
SELECT * FROM contacts;