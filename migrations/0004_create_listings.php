<?php

return [
    'up' => <<<'SQL'
CREATE TABLE IF NOT EXISTS listings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    owner_id INT UNSIGNED NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    university_id INT UNSIGNED NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    total_spots INT UNSIGNED NOT NULL,
    allowed_gender ENUM('male', 'female', 'mixed') NOT NULL,
    room_type ENUM('single', 'shared', 'apartment') NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_owner (owner_id),
    INDEX idx_university (university_id),
    INDEX idx_active_university (is_active, university_id),
    INDEX idx_allowed_gender (allowed_gender),
    INDEX idx_price (price),
    FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (university_id) REFERENCES universities(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,
    'down' => 'DROP TABLE IF EXISTS listings;',
];
