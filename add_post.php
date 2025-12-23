<?php
require_once 'Blog.php';
$blog = new Blog();
if (isset($_POST['add']) && isset($_SESSION['user_id'])) {
    $blog->addNews($_POST['title'], $_POST['content']);
}
header("Location: index.php");
?>