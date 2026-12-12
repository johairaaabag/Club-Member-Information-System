CREATE DATABASE IF NOT EXISTS club_member_db;
USE club_member_db;

DROP TABLE IF EXISTS members;

CREATE TABLE members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_number VARCHAR(30) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    interest_group VARCHAR(100) NOT NULL,
    membership_level INT NOT NULL
);

INSERT INTO members (member_number, full_name, email, interest_group, membership_level) VALUES
('MEM-001', 'Angela Flores', 'angela@gmail.com', 'Photography', 1),
('MEM-002', 'Marga Reyes', 'marga@gmail.com', 'Hiking', 2),
('MEM-003', 'Casey Lim', 'casey@gmail.com', 'Chess', 3);
