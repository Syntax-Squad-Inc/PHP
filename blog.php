<?php
session_start();
require 'db.php';

$search          = trim($_GET['search'] ?? '');
$category_filter = trim($_GET['category'] ?? '');
$tag_filter      = trim($_GET['tag'] ?? '');
$page            = max(1, (int)($_GET['page'] ?? 1));
$limit           = 6;
$offset          = ($page - 1) * $limit;
 
// build WHERE clause
$where  = "WHERE p.status = 'published'";
$params = [];
$types  = "";
 
if ($search) {
    $where   .= " AND (p.title LIKE ? OR u.username LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types   .= "ss";
}
if ($category_filter) {
    $where   .= " AND c.slug = ?";
    $params[] = $category_filter;
    $types   .= "s";
}
if ($tag_filter) {
    $where .= " AND EXISTS (
        SELECT 1 FROM post_tags pt
        JOIN tags tg ON pt.tag_id = tg.id
        WHERE pt.post_id = p.id AND tg.slug = ?
    )";
    $params[] = $tag_filter;
    $types   .= "s";
}
 
// total count for pagination
$count_sql = "
    SELECT COUNT(DISTINCT p.id) as total
    FROM posts p
    JOIN users u ON p.user_id = u.id
    LEFT JOIN categories c ON p.category_id = c.id
    $where
";
if (!empty($params)) {
    $count_stmt = $conn->prepare($count_sql);
    $count_stmt->bind_param($types, ...$params);
    $count_stmt->execute();
    $total = $count_stmt->get_result()->fetch_assoc()['total'];
    $count_stmt->close();
} else {
    $total = $conn->query($count_sql)->fetch_assoc()['total'];
}
 
$total_pages = max(1, ceil($total / $limit));
 
// fetch posts
$fetch_sql = "
    SELECT p.id, p.title, p.slug, p.content, p.views, p.created_at,
           u.username, u.full_name, u.avatar,
           c.name AS category_name, c.slug AS category_slug,
           COUNT(DISTINCT cm.id) AS comment_count
    FROM posts p
    JOIN users u ON p.user_id = u.id
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN comments cm ON cm.post_id = p.id
    $where
    GROUP BY p.id
    ORDER BY p.created_at DESC
    LIMIT ? OFFSET ?
";
 
$fetch_params = array_merge($params, [$limit, $offset]);
$fetch_types  = $types . "ii";
 
$stmt = $conn->prepare($fetch_sql);
if (!empty($fetch_params)) {
    $stmt->bind_param($fetch_types, ...$fetch_params);
}
$stmt->execute();
$posts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
 
// fetch all categories with post counts for sidebar
$cats = $conn->query("
    SELECT c.name, c.slug, COUNT(DISTINCT p.id) AS post_count
    FROM categories c
    LEFT JOIN posts p ON p.category_id = c.id AND p.status = 'published'
    GROUP BY c.id
    ORDER BY post_count DESC
")->fetch_all(MYSQLI_ASSOC);
 
// fetch popular tags for sidebar
$popular_tags = $conn->query("
    SELECT t.name, t.slug, COUNT(pt.post_id) AS post_count
    FROM tags t
    JOIN post_tags pt ON pt.tag_id = t.id
    JOIN posts p ON pt.post_id = p.id AND p.status = 'published'
    GROUP BY t.id
    ORDER BY post_count DESC
    LIMIT 20
")->fetch_all(MYSQLI_ASSOC);
 
// active filter label
$active_filter = '';
if ($category_filter) {
    foreach ($cats as $cat) {
        if ($cat['slug'] === $category_filter) {
            $active_filter = 'Category: ' . $cat['name'];
            break;
        }
    }
} elseif ($tag_filter) {
    $active_filter = 'Tag: #' . $tag_filter;
} elseif ($search) {
    $active_filter = 'Search: "' . htmlspecialchars($search) . '"';
}
require 'templates/blog_form.php';
?>