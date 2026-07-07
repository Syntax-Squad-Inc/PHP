<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// fetch user info
$stmt = $conn->prepare("SELECT username, full_name, avatar FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// stats
$stats = [];

$r = $conn->prepare("SELECT COUNT(*) as total FROM posts WHERE user_id = ?");
$r->bind_param("i", $user_id);
$r->execute();
$stats['total_posts'] = $r->get_result()->fetch_assoc()['total'];
$r->close();

$r = $conn->prepare("SELECT COUNT(*) as total FROM posts WHERE user_id = ? AND status = 'published'");
$r->bind_param("i", $user_id);
$r->execute();
$stats['published'] = $r->get_result()->fetch_assoc()['total'];
$r->close();

$r = $conn->prepare("SELECT COUNT(*) as total FROM posts WHERE user_id = ? AND status = 'draft'");
$r->bind_param("i", $user_id);
$r->execute();
$stats['drafts'] = $r->get_result()->fetch_assoc()['total'];
$r->close();

$r = $conn->prepare("SELECT COALESCE(SUM(views), 0) as total FROM posts WHERE user_id = ?");
$r->bind_param("i", $user_id);
$r->execute();
$stats['total_views'] = $r->get_result()->fetch_assoc()['total'];
$r->close();

$r = $conn->prepare("SELECT COUNT(*) as total FROM comments c JOIN posts p ON c.post_id = p.id WHERE p.user_id = ?");
$r->bind_param("i", $user_id);
$r->execute();
$stats['total_comments'] = $r->get_result()->fetch_assoc()['total'];
$r->close();

// recent posts
$r = $conn->prepare("SELECT id, title, status, views, created_at FROM posts WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$r->bind_param("i", $user_id);
$r->execute();
$recent_posts = $r->get_result()->fetch_all(MYSQLI_ASSOC);
$r->close();

// recent activity (latest comments on user's posts)
$r = $conn->prepare("
    SELECT c.content, c.created_at, u.username, p.title, p.id as post_id
    FROM comments c
    JOIN posts p ON c.post_id = p.id
    JOIN users u ON c.user_id = u.id
    WHERE p.user_id = ?
    ORDER BY c.created_at DESC
    LIMIT 5
");
$r->bind_param("i", $user_id);
$r->execute();
$recent_comments = $r->get_result()->fetch_all(MYSQLI_ASSOC);
$r->close();

$avatarUrl = !empty($user['avatar'])
    ? '/uploads/avatars/' . htmlspecialchars($user['avatar'])
    : 'https://ui-avatars.com/api/?name=' . urlencode($user['username']) . '&background=2563eb&color=fff&size=64';

$displayName = $user['full_name'] ?: $user['username'];
$hour = (int)date('H');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

require 'templates/dashboard.php';
?>