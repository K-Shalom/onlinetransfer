-- OPTW Database Schema & Sample Data

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','club') NOT NULL,
    is_verified TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE clubs (
    club_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    club_name VARCHAR(100) NOT NULL,
    country VARCHAR(50),
    manager VARCHAR(100),
    contact VARCHAR(100),
    license_no VARCHAR(50),
    logo_url VARCHAR(255),
    status ENUM('pending','active','rejected') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX(user_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

CREATE TABLE players (
    player_id INT AUTO_INCREMENT PRIMARY KEY,
    club_id INT,
    name VARCHAR(100) NOT NULL,
    age INT,
    nationality VARCHAR(50),
    position VARCHAR(50),
    market_value DECIMAL(12,2),
    contract_end DATE,
    health_status VARCHAR(50),
    photo_url VARCHAR(255),
    status ENUM('active','listed','transferred') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX(club_id),
    FOREIGN KEY (club_id) REFERENCES clubs(club_id)
);

CREATE TABLE transfers (
    transfer_id INT AUTO_INCREMENT PRIMARY KEY,
    player_id INT,
    seller_club_id INT,
    buyer_club_id INT NULL,
    type ENUM('permanent','loan','free'),
    amount DECIMAL(12,2) NULL,
    status ENUM('initiated','negotiation','accepted','rejected','completed') DEFAULT 'initiated',
    agreement_url VARCHAR(255) NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX(player_id),
    INDEX(seller_club_id),
    INDEX(buyer_club_id),
    FOREIGN KEY (player_id) REFERENCES players(player_id),
    FOREIGN KEY (seller_club_id) REFERENCES clubs(club_id),
    FOREIGN KEY (buyer_club_id) REFERENCES clubs(club_id)
);

CREATE TABLE offers (
    offer_id INT AUTO_INCREMENT PRIMARY KEY,
    transfer_id INT,
    buyer_club_id INT,
    offered_amount DECIMAL(12,2),
    status ENUM('pending','accepted','rejected','countered') DEFAULT 'pending',
    INDEX(transfer_id),
    INDEX(buyer_club_id),
    FOREIGN KEY (transfer_id) REFERENCES transfers(transfer_id),
    FOREIGN KEY (buyer_club_id) REFERENCES clubs(club_id)
);

CREATE TABLE wishlists (
    wishlist_id INT AUTO_INCREMENT PRIMARY KEY,
    club_id INT,
    player_id INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX(club_id),
    INDEX(player_id),
    FOREIGN KEY (club_id) REFERENCES clubs(club_id),
    FOREIGN KEY (player_id) REFERENCES players(player_id)
);

CREATE TABLE notifications (
    notif_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    message TEXT,
    type VARCHAR(50),
    is_read TINYINT(1) DEFAULT 0,
    sent_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX(user_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

CREATE TABLE audit_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    action VARCHAR(100),
    target_table VARCHAR(50),
    target_id INT NULL,
    ip_address VARCHAR(45),
    user_agent VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX(user_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

CREATE TABLE messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    sender_club_id INT,
    receiver_club_id INT,
    transfer_id INT NULL,
    content TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX(sender_club_id),
    INDEX(receiver_club_id),
    INDEX(transfer_id),
    FOREIGN KEY (sender_club_id) REFERENCES clubs(club_id),
    FOREIGN KEY (receiver_club_id) REFERENCES clubs(club_id),
    FOREIGN KEY (transfer_id) REFERENCES transfers(transfer_id)
);

CREATE TABLE settings (
    setting_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE,
    value TEXT
);

CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    transfer_id INT,
    payer_club_id INT,
    receiver_club_id INT,
    amount DECIMAL(12,2),
    method VARCHAR(50),
    date DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX(transfer_id),
    INDEX(payer_club_id),
    INDEX(receiver_club_id),
    FOREIGN KEY (transfer_id) REFERENCES transfers(transfer_id),
    FOREIGN KEY (payer_club_id) REFERENCES clubs(club_id),
    FOREIGN KEY (receiver_club_id) REFERENCES clubs(club_id)
);

CREATE TABLE player_stats (
    stat_id INT AUTO_INCREMENT PRIMARY KEY,
    player_id INT,
    season VARCHAR(20),
    matches INT,
    goals INT,
    assists INT,
    rating DECIMAL(4,2),
    INDEX(player_id),
    FOREIGN KEY (player_id) REFERENCES players(player_id)
);

CREATE TABLE email_queue (
    email_id INT AUTO_INCREMENT PRIMARY KEY,
    recipient VARCHAR(150),
    subject VARCHAR(255),
    body TEXT,
    status ENUM('pending','sent','failed') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE system_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    level ENUM('info','warn','error'),
    message TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Sample Data
INSERT INTO users (name, email, password, role, is_verified) VALUES
('Admin User', 'admin@optw.com', '$2y$10$examplehash', 'admin', 1),
('Club Alpha', 'alpha@club.com', '$2y$10$examplehash', 'club', 1),
('Club Beta', 'beta@club.com', '$2y$10$examplehash', 'club', 1),
('Club Gamma', 'gamma@club.com', '$2y$10$examplehash', 'club', 1);

INSERT INTO clubs (user_id, club_name, country, manager, contact, license_no, logo_url, status) VALUES
(2, 'Alpha FC', 'England', 'John Smith', '123456789', 'LIC123', '/uploads/alpha.png', 'active'),
(3, 'Beta United', 'Spain', 'Carlos Ruiz', '987654321', 'LIC456', '/uploads/beta.png', 'active'),
(4, 'Gamma SC', 'Germany', 'Hans Müller', '555666777', 'LIC789', '/uploads/gamma.png', 'active');

INSERT INTO players (club_id, name, age, nationality, position, market_value, contract_end, health_status, photo_url, status) VALUES
(1, 'David King', 25, 'England', 'Forward', 5000000, '2026-06-30', 'Fit', '/uploads/david.png', 'active'),
(1, 'Alex Green', 22, 'England', 'Midfielder', 3500000, '2025-06-30', 'Fit', '/uploads/alex.png', 'active'),
(2, 'Miguel Torres', 28, 'Spain', 'Defender', 4200000, '2026-06-30', 'Fit', '/uploads/miguel.png', 'active'),
(2, 'Luis Garcia', 24, 'Spain', 'Goalkeeper', 3000000, '2025-06-30', 'Fit', '/uploads/luis.png', 'active'),
(3, 'Max Weber', 27, 'Germany', 'Forward', 4800000, '2026-06-30', 'Fit', '/uploads/max.png', 'active'),
(3, 'Timo Werner', 23, 'Germany', 'Midfielder', 3700000, '2025-06-30', 'Fit', '/uploads/timo.png', 'active'),
(1, 'Sam Brown', 21, 'England', 'Defender', 2500000, '2025-06-30', 'Fit', '/uploads/sam.png', 'active'),
(2, 'Pedro Lopez', 26, 'Spain', 'Forward', 4100000, '2026-06-30', 'Fit', '/uploads/pedro.png', 'active'),
(3, 'Felix Baum', 29, 'Germany', 'Goalkeeper', 3200000, '2025-06-30', 'Fit', '/uploads/felix.png', 'active'),
(1, 'Chris Wood', 24, 'England', 'Midfielder', 3300000, '2025-06-30', 'Fit', '/uploads/chris.png', 'active');

INSERT INTO transfers (player_id, seller_club_id, buyer_club_id, type, amount, status) VALUES
(1, 1, 2, 'permanent', 5200000, 'initiated'),
(3, 2, 3, 'loan', 1000000, 'negotiation'),
(5, 3, 1, 'free', NULL, 'accepted'),
(7, 1, 3, 'permanent', 2600000, 'completed'),
(8, 2, 1, 'loan', 900000, 'rejected');

INSERT INTO offers (transfer_id, buyer_club_id, offered_amount, status) VALUES
(1, 2, 5100000, 'pending'),
(2, 3, 950000, 'countered'),
(3, 1, 0, 'accepted'),
(4, 3, 2550000, 'accepted'),
(5, 1, 850000, 'rejected');

-- Add more sample data as needed for testing.
