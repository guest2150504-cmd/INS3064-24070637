CREATE DATABASE IF NOT EXISTS contact_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE contact_manager;
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE,
    phone VARCHAR(20),
    group_name VARCHAR(50) DEFAULT 'General',
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
INSERT IGNORE INTO contacts (name,email,phone,group_name,notes) VALUES ('Alex Reed','contact1@example.org','0900000000','Family','Sample contact');
INSERT IGNORE INTO contacts (name,email,phone,group_name,notes) VALUES ('Morgan Bell','contact2@example.org','0900000001','Friends','Sample contact');
INSERT IGNORE INTO contacts (name,email,phone,group_name,notes) VALUES ('Jamie Lin','contact3@example.org','0900000002','Work','Sample contact');
INSERT IGNORE INTO contacts (name,email,phone,group_name,notes) VALUES ('Taylor Park','contact4@example.org','0900000003','Other','Sample contact');
INSERT IGNORE INTO contacts (name,email,phone,group_name,notes) VALUES ('Sam Hale','contact5@example.org','0900000004','General','Sample contact');
