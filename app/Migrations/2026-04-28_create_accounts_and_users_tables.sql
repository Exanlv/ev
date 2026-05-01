CREATE TABLE accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email_hash TEXT,
    email TEXT,
    password TEXT
    -- created_at DATETIME
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT,
    name TEXT,
    -- created_at DATETIME,
    CONSTRAINT fk_users_accounts
        FOREIGN KEY (account_id) REFERENCES accounts(id)
        ON DELETE CASCADE
);
