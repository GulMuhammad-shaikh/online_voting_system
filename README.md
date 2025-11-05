# Online Voting System (Core PHP + Bootstrap 5)

## What is included
- Core PHP files for user registration & login
- Admin interface to add/view candidates
- Users can vote once; results shown
- Bootstrap 5 for styling

## Setup
1. Place this folder in your webserver root (e.g., XAMPP `htdocs`).
2. Create a MySQL database named `voting_db`.
3. Run the SQL below to create tables and a demo admin:

```
CREATE DATABASE voting_db;
USE voting_db;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100),
  password VARCHAR(255)
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100),
  email VARCHAR(150) UNIQUE,
  password VARCHAR(255),
  has_voted TINYINT(1) DEFAULT 0
);

CREATE TABLE candidates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  party VARCHAR(100),
  votes INT DEFAULT 0
);

-- create demo admin (password: admin123)
INSERT INTO admins (username, password) VALUES ('admin', '{PASSWORD_HASH}');
```

Important: Replace {PASSWORD_HASH} with a PHP-generated hash:
Run this small PHP to get the hash:
```
<?php
echo password_hash('admin123', PASSWORD_DEFAULT);
?>
```

4. Update DB credentials in `config/db.php` if needed.
5. Open in browser: http://localhost/online_voting_system

## Notes
- For production, add CSRF protection, input validation, and HTTPS.
- This project is for learning/portfolio purposes.
