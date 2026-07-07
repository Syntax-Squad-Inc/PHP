<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title']);
    $content = trim($_POST['content']);
    $status  = $_POST['status'] === 'published' ? 'published' : 'draft';

    if (empty($title)) {
        $errors[] = "Title is required.";
    }
    if (empty($content)) {
        $errors[] = "Content is required.";
    }

    if (empty($errors)) {
        // generate slug from title
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $title), '-'));
        // make slug unique
        $base_slug = $slug;
        $i = 1;
        while (true) {
            $check = $conn->prepare("SELECT id FROM posts WHERE slug = ?");
            $check->bind_param("s", $slug);
            $check->execute();
            $check->store_result();
            if ($check->num_rows === 0) break;
            $slug = $base_slug . '-' . $i++;
            $check->close();
        }

        $stmt = $conn->prepare("INSERT INTO posts (user_id, title, slug, content, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $_SESSION['user_id'], $title, $slug, $content, $status);

        if ($stmt->execute()) {
            $post_id = $stmt->insert_id;
            $stmt->close();
            header("Location: post_edit.php?id=$post_id&created=1");
            exit();
        } else {
            $errors[] = "Failed to save post. Please try again.";
        }
    }
}
require 'templates/post_create_form.php';
?>