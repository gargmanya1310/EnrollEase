CREATE TABLE sign_up (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email_id VARCHAR(255) UNIQUE NOT NULL,
    phone_no VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    reset_token_hash VARCHAR(64) UNIQUE NULL,
    reset_token_expires_at DATETIME NULL,
    account_activation_hash VARCHAR(64) UNIQUE NULL,
    user_type VARCHAR(50) DEFAULT 'user'
);

