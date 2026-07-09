<?php
session_start();
require 'db.php';
require 'includes/tag_helper.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
 
$errors = [];
 
// fetch categories for dropdown
$categories = $conn->query("SELECT id, name FROM categories ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $status  = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';
 
    if (empty($title))   $errors[] = "Title is required.";
    if (empty($content)) $errors[] = "Content is required.";
 
    if (empty($errors)) {
        // generate unique slug
        $slug      = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $title), '-'));
        $base_slug = $slug;
        $i = 1;
        while (true) {
            $check = $conn->prepare("SELECT id FROM posts WHERE slug = ?");
            $check->bind_param("s", $slug);
            $check->execute();
            $check->store_result();
            if ($check->num_rows === 0) { $check->close(); break; }
            $check->close();
            $slug = $base_slug . '-' . $i++;
        }
 
        $category_id = (int)($_POST['category_id'] ?? 0) ?: null;
 
        $stmt = $conn->prepare("INSERT INTO posts (user_id, title, slug, content, status, category_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssi", $_SESSION['user_id'], $title, $slug, $content, $status, $category_id);
 
        if ($stmt->execute()) {
            $post_id = $stmt->insert_id;
            $stmt->close();
 
            // save tags
            saveTagsForPost($conn, $post_id, $_POST['tags'] ?? '');
 
            header("Location: post_edit.php?id=$post_id&created=1");
            exit();
        } else {
            $errors[] = "Failed to save post. Please try again.";
            $stmt->close();
        }
    }
}
require 'templates/post_create_form.php';
?>