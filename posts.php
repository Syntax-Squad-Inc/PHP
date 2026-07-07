<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$filter = $_GET['status'] ?? 'all';
$search = trim($_GET['search'] ?? '');

$where  = "WHERE p.user_id = ?";
$params = [$_SESSION['user_id']];
$types  = "i";

if ($filter !== 'all') {
    $where   .= " AND p.status = ?";
    $params[] = $filter;
    $types   .= "s";
}
if ($search) {
    $where   .= " AND p.title LIKE ?";
    $params[] = "%$search%";
    $types   .= "s";
}

$stmt = $conn->prepare("
    SELECT p.id, p.title, p.status, p.views, p.created_at,
           COUNT(c.id) as comment_count
    FROM posts p
    LEFT JOIN comments c ON c.post_id = p.id
    $where
    GROUP BY p.id
    ORDER BY p.created_at DESC
");
$stmt->bind_param($types, ...$params);
$stmt->execute();
$posts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$deleted = isset($_GET['deleted']);
require 'templates/posts_form.php';
?>
