<?php
session_start();
require 'db.php';

$search = trim($_GET['search'] ?? '');
$page   = max(1, (int)($_GET['page'] ?? 1));
$limit  = 6;
$offset = ($page - 1) * $limit;

$where  = "WHERE p.status = 'published'";
$params = [];
$types  = "";

if ($search) {
    $where   .= " AND (p.title LIKE ? OR u.username LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types   .= "ss";
}

// total count for pagination
$count_sql = "SELECT COUNT(*) as total FROM posts p JOIN users u ON p.user_id = u.id $where";
if ($search) {
    $count_stmt = $conn->prepare($count_sql);
    $count_stmt->bind_param($types, ...$params);
    $count_stmt->execute();
    $total = $count_stmt->get_result()->fetch_assoc()['total'];
    $count_stmt->close();
} else {
    $total = $conn->query($count_sql)->fetch_assoc()['total'];
}

$total_pages = ceil($total / $limit);

// fetch posts
$sql = "
    SELECT p.id, p.title, p.slug, p.content, p.views, p.created_at,
           u.username, u.full_name, u.avatar,
           COUNT(c.id) as comment_count
    FROM posts p
    JOIN users u ON p.user_id = u.id
    LEFT JOIN comments c ON c.post_id = p.id
    $where
    GROUP BY p.id
    ORDER BY p.created_at DESC
    LIMIT ? OFFSET ?
";

if ($search) {
    $stmt = $conn->prepare($sql);
    $all_params   = array_merge($params, [$limit, $offset]);
    $all_types    = $types . "ii";
    $stmt->bind_param($all_types, ...$all_params);
} else {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $limit, $offset);
}
$stmt->execute();
$posts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

require 'templates/blog_form.php';
?>