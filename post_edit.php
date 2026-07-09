<?php
session_start();
require 'db.php';
require 'includes/tag_helper.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
 
$post_id = (int)($_GET['id'] ?? 0);
if (!$post_id) {
    header("Location: posts.php");
    exit();
}
 
// fetch post — must belong to this user
$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $post_id, $_SESSION['user_id']);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
$stmt->close();
 
if (!$post) {
    header("Location: posts.php");
    exit();
}
 
// fetch categories and current tags
$categories = $conn->query("SELECT id, name FROM categories ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);
$post_tags  = getTagsForPost($conn, $post_id);
$tags_csv   = implode(', ', array_column($post_tags, 'name'));
 
$errors  = [];
$success = isset($_GET['created']) ? "Post created successfully!" : '';
 
// handle delete
if (isset($_POST['delete'])) {
    $del = $conn->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?");
    $del->bind_param("ii", $post_id, $_SESSION['user_id']);
    $del->execute();
    $del->close();
    header("Location: posts.php?deleted=1");
    exit();
}
 
// handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['delete'])) {
    $title   = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $status  = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';
 
    if (empty($title))   $errors[] = "Title is required.";
    if (empty($content)) $errors[] = "Content is required.";
 
    if (empty($errors)) {
        // regenerate slug only if title changed
        $slug = $post['slug'];
        if ($title !== $post['title']) {
            $slug      = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $title), '-'));
            $base_slug = $slug;
            $i = 1;
            while (true) {
                $check = $conn->prepare("SELECT id FROM posts WHERE slug = ? AND id != ?");
                $check->bind_param("si", $slug, $post_id);
                $check->execute();
                $check->store_result();
                if ($check->num_rows === 0) { $check->close(); break; }
                $check->close();
                $slug = $base_slug . '-' . $i++;
            }
        }
 
        $category_id = (int)($_POST['category_id'] ?? 0) ?: null;
 
        $update = $conn->prepare("UPDATE posts SET title = ?, slug = ?, content = ?, status = ?, category_id = ? WHERE id = ? AND user_id = ?");
        $update->bind_param("ssssiis", $title, $slug, $content, $status, $category_id, $post_id, $_SESSION['user_id']);
 
        if ($update->execute()) {
            // save tags
            saveTagsForPost($conn, $post_id, $_POST['tags'] ?? '');
            $post_tags = getTagsForPost($conn, $post_id);
            $tags_csv  = implode(', ', array_column($post_tags, 'name'));
 
            $success = "Post updated successfully!";
            $post['title']       = $title;
            $post['content']     = $content;
            $post['status']      = $status;
            $post['slug']        = $slug;
            $post['category_id'] = $category_id;
        } else {
            $errors[] = "Failed to update post.";
        }
        $update->close();
    }
}
 
// fetch comments for this post
$stmt = $conn->prepare("
    SELECT c.id, c.content, c.created_at, u.username
    FROM comments c
    JOIN users u ON c.user_id = u.id
    WHERE c.post_id = ?
    ORDER BY c.created_at DESC
");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$comments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
require 'templates/post_edit_form.php';
?>