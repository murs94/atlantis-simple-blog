<?php include 'db.php';?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple Blog Atlantis.Asia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?>">

<body class="bg-light">

<div class="container py-4">

    <!-- Admin Panel -->

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2> Simple One-Page Blog </h2>

        <?php if (!isset($_SESSION['admin'])): ?>
            <a href="login.php" class="btn btn-sm btn-outline-primary">
                Admin Login
            </a>
        <?php else: ?>
            <div>
                <span class="badge bg-success me-2">Admin</span>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">
                    Logout
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php if(isset($_SESSION['admin'])): ?>
    <div class="card mb-4">
        <div class="card-body">
            <h5>Add Post</h5>
            <input class="form-control mb-2" id="title" placeholder="Title">
            <textarea class="form-control mb-2" id="content" placeholder="Content"></textarea>
            <button id="addPost" class="btn btn-primary">Add</button>
            <a href="logout.php" class="btn btn-danger float-end">Logout</a>
        </div>
    </div>
    <?php endif; ?>

    <!-- Blog Posts -->
    <?php
    $posts = $conn->query("SELECT * FROM posts ORDER BY id DESC");
    while($p = $posts->fetch_assoc()):
    ?>
    <div class="card mb-3">
        <div class="card-body">
            <h4><?= $p['title'] ?></h4>
            <p><?= nl2br($p['content']) ?></p>

            <?php if(isset($_SESSION['admin'])): ?>
                <button class="btn btn-sm btn-warning editPost" data-id="<?= $p['id'] ?>">Edit</button>
                <button class="btn btn-sm btn-danger deletePost" data-id="<?= $p['id'] ?>">Delete</button>
            <?php endif; ?>

            <hr>

            <!-- Comments -->
            <h6>Comments</h6>
            <?php
            $comments = $conn->query("SELECT * FROM comments WHERE post_id=".$p['id']);
            while($c = $comments->fetch_assoc()):
            ?>
                <small><b><?= $c['name'] ?>:</b> <?= $c['comment'] ?></small><br>
            <?php endwhile; ?>

            <!-- Add Comment -->
            <input class="form-control mt-2 name" placeholder="Your name">
            <textarea class="form-control mt-2 comment" placeholder="Comment" required></textarea>
            <button class="btn btn-sm btn-secondary mt-2 addComment" data-id="<?= $p['id'] ?>">Comment</button>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<script src="script.js"></script>
</body>
</html>
