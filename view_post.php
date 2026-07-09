<?php
session_start();
require 'db.php';
require 'includes/tag_helper.php';
 

$slug = trim($_GET['slug'] ?? '');
if (!$slug) {
    header("Location: blog.php");
    exit();
}
 
// fetch post — try by slug first, fall back to ID for old posts
$stmt = $conn->prepare("
    SELECT p.*, 
           u.username, u.full_name, u.avatar, u.bio AS author_bio,
           c.name AS category_name, c.slug AS category_slug
    FROM posts p
    JOIN users u ON p.user_id = u.id
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE (p.slug = ? OR p.id = ?) AND p.status = 'published'
    LIMIT 1
");
$id_fallback = is_numeric($slug) ? (int)$slug : 0;
$stmt->bind_param("si", $slug, $id_fallback);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
$stmt->close();
 
if (!$post) {
    http_response_code(404);
    include 'templates/404.php';
    exit();
}
 
// increment view count
$conn->query("UPDATE posts SET views = views + 1 WHERE id = " . (int)$post['id']);
 
// fetch tags for this post
$post_tags = getTagsForPost($conn, $post['id']);
 
// handle comment submission
$comment_errors  = [];
$comment_success = '';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $comment_content = trim($_POST['comment'] ?? '');
    if (empty($comment_content)) {
        $comment_errors[] = "Comment cannot be empty.";
    } elseif (strlen($comment_content) > 1000) {
        $comment_errors[] = "Comment must be under 1000 characters.";
    } else {
        $c = $conn->prepare("INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)");
        $c->bind_param("iis", $post['id'], $_SESSION['user_id'], $comment_content);
        if ($c->execute()) {
            header("Location: view_post.php?slug=" . urlencode($post['slug']) . "#comments");
            exit();
        } else {
            $comment_errors[] = "Failed to post comment.";
        }
        $c->close();
    }
}
 
// fetch comments
$stmt = $conn->prepare("
    SELECT c.content, c.created_at, u.username, u.avatar, u.full_name
    FROM comments c
    JOIN users u ON c.user_id = u.id
    WHERE c.post_id = ?
    ORDER BY c.created_at ASC
");
$stmt->bind_param("i", $post['id']);
$stmt->execute();
$comments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
 
// fetch related posts (same author, excluding current)
$stmt = $conn->prepare("
    SELECT title, slug, created_at, views
    FROM posts
    WHERE user_id = ? AND status = 'published' AND id != ?
    ORDER BY created_at DESC
    LIMIT 3
");
$stmt->bind_param("ii", $post['user_id'], $post['id']);
$stmt->execute();
$related = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
 
// safe fallbacks for author info
$authorName   = !empty($post['full_name']) ? $post['full_name'] : (!empty($post['username']) ? $post['username'] : 'Unknown');
$authorHandle = !empty($post['username']) ? $post['username'] : '';
 
$authorAvatar = !empty($post['avatar'])
    ? '/uploads/avatars/' . htmlspecialchars($post['avatar'])
    : 'https://ui-avatars.com/api/?name=' . urlencode($authorName ?: 'U') . '&background=2563eb&color=fff&size=128';
 
$readingTime = max(1, ceil(str_word_count($post['content']) / 200));

require 'templates/view_post_form.php';
?>