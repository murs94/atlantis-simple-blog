<?php
include 'db.php';

verify_csrf();

$conn->query("INSERT INTO comments (post_id, name, comment)
              VALUES ('{$_POST['post_id']}', '{$_POST['name']}', '{$_POST['comment']}')");
