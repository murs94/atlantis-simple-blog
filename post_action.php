<?php
include 'db.php';

//verify csrf while crud
verify_csrf();

if(!isset($_SESSION['admin'])) exit;

if($_POST['action'] == 'add'){
    $conn->query("INSERT INTO posts (title, content)
                  VALUES ('{$_POST['title']}', '{$_POST['content']}')");
}

if($_POST['action'] == 'delete'){
    $conn->query("DELETE FROM posts WHERE id=".$_POST['id']);
}
