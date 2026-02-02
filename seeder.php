<?php
include 'db.php';

/**
 * WARNING:
 * Run this ONLY ONCE.
 * Delete this file after seeding.
 */

echo "<pre>";

// Clear old data (optional but clean)
$conn->query("DELETE FROM comments");
$conn->query("DELETE FROM posts");

// Reset auto increment
$conn->query("ALTER TABLE posts AUTO_INCREMENT = 1");
$conn->query("ALTER TABLE comments AUTO_INCREMENT = 1");

// Sample data
$posts = [
    "Getting Started with PHP",
    "Why Vanilla PHP Still Matters",
    "Understanding CSRF Protection",
    "Using jQuery with PHP",
    "Bootstrap Tips for Clean UI",
    "Building a Simple Blog System",
    "Admin vs Public Access Explained",
    "How AJAX Improves UX",
    "Security Basics for PHP Apps",
    "Deploying PHP Projects Safely"
];

$postStmt = $conn->prepare(
    "INSERT INTO posts (title, content) VALUES (?, ?)"
);

$commentStmt = $conn->prepare(
    "INSERT INTO comments (post_id, name, comment) VALUES (?, ?, ?)"
);

foreach ($posts as $index => $title) {

    $content = "This is sample content for '{$title}'. 
It demonstrates how a simple one-page blog works using vanilla PHP, jQuery, Bootstrap, and MySQL.";

    $postStmt->bind_param("ss", $title, $content);
    $postStmt->execute();

    $postId = $conn->insert_id;

    // Add 2–3 comments per post
    $comments = [
        ["Ali", "Nice article, very clear explanation!"],
        ["Siti", "This helped me understand the concept better."],
        ["John", "Looking forward to more posts like this."]
    ];

    $totalComments = rand(2, 3);

    for ($i = 0; $i < $totalComments; $i++) {
        $commentStmt->bind_param(
            "iss",
            $postId,
            $comments[$i][0],
            $comments[$i][1]
        );
        $commentStmt->execute();
    }

    echo "Seeded post {$postId}: {$title}\n";
}

echo "\n Seeding completed successfully!";
