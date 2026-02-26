<?php

return [
    'up' => <<<'SQL'
CREATE TABLE IF NOT EXISTS student_profiles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    gender ENUM('male', 'female') NOT NULL,
    age TINYINT UNSIGNED NOT NULL,
    origin_city VARCHAR(100) NOT NULL,
    governorate VARCHAR(100) NOT NULL,
    budget_min DECIMAL(10,2) NOT NULL,
    budget_max DECIMAL(10,2) NOT NULL,
    cleanliness_level ENUM('low', 'medium', 'high') NOT NULL DEFAULT 'medium',
    smoking TINYINT(1) NOT NULL DEFAULT 0,
    sleep_schedule ENUM('early', 'normal', 'late') NOT NULL DEFAULT 'normal',
    show_public_profile TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_user_id (user_id),
    INDEX idx_gender (gender),
    INDEX idx_governorate (governorate),
    INDEX idx_budget (budget_min, budget_max),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,
    'down' => 'DROP TABLE IF EXISTS student_profiles;',
];
