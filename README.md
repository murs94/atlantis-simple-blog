# Simple One-Page Blog (Vanilla PHP)

A lightweight one-page blog built with Vanilla PHP, MySQL, Bootstrap, and jQuery.

## Features

- **Public Access:** Users can view posts and add comments.
- **Admin Management:** Admins can log in to manage blog posts (Create, Read, Delete).
- **Security:** CSRF protection enabled and session-based authentication.
- **User Experience:** AJAX-based / jQuery interactions for a seamless experience without page reloads.
- **Zero Dependencies:** No heavy PHP frameworks required.

## Requirements

- PHP 8.0+
- MySQL 5.7+ (or MariaDB)
- Apache / Nginx
- XAMPP / Laragon / LAMP / WAMP (recommended for local development)

## Project Structure

/simple-blog
│
├── db.php            # Database connection configuration
├── index.php         # Main page (Feed)
├── login.php         # Admin login page
├── logout.php        # Session destruction
├── post_action.php   # Backend logic for posts
├── comment.php       # Backend logic for comments
├── script.js         # Frontend AJAX logic
├── seed.php          # Database seeder (Sample data)
└── README.md         # Project documentation / Project Instruction Configuration

## Installation & Configuration

### 1. Clone or Download Project

Clone the repository or download and extract the files into your web root folder (e.g., htdocs/ for XAMPP or www/ for Laragon).

git clone https://github.com/murs94/atlantis-simple-blog.git

### 2. Create Database

Open phpMyAdmin or your MySQL CLI and run the following SQL commands to create the database and tables:

CREATE DATABASE simple_blog;
USE simple_blog;

CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    content TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT,
    name VARCHAR(100),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255)
);

-- Default Admin User
INSERT INTO admins (username, password) VALUES ('admin', MD5('admin123'));

### 3. Configure Database Connection

Open db.php and verify your database credentials:

$conn = new mysqli("localhost", "root", "", "simple_blog");

Update the arguments ("host", "username", "password", "database") if your local setup differs from the defaults.

### 4. Run Database Seeder (Optional)

To populate the blog with sample data (10 posts and associated comments), open the following URL in your browser:

http://localhost/simple-blog/seed.php

Important: Delete seed.php after running it to prevent re-seeding the database.

## Admin Access

To access administrative features, navigate to /login.php.

- **Username:** admin
- **Password:** admin123

### Admin Capabilities
- Add new blog posts.
- Delete existing blog posts.
- View all comments.
- Note: Admin controls are conditionally rendered and only visible when logged in.

## Security Features

- **CSRF Protection:** Tokens are generated per session, sent via AJAX headers, and verified on all state-changing actions (write/delete).
- **Session-Based Authentication:** Admin actions are protected server-side; public users cannot access admin endpoints.
- **Server-Side Validation:** All form fields are validated on both the frontend and backend.

## UI & UX

- Bootstrap 5 responsive layout.
- Enhanced admin login UI.
- jQuery AJAX implementation for instant feedback.

## Development Notes

- Built with pure PHP (no framework).
- Uses prepared statements for database writes to prevent SQL injection.
- Designed for learning, demonstrations, and portfolio usage.

## Recommended Improvements

For production use, consider implementing the following:
- Replace MD5 hashing with password_hash() and password_verify().
- Add a modal for editing existing posts.
- Implement rate-limiting for comments.
- Add pagination for blog posts.
- Enable HTTPS and secure cookies.

## License

This project is created for learning and demonstration purposes.