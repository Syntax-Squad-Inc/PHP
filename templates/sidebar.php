<?php
$current = basename($_SERVER['PHP_SELF']);
$avatarUrl = !empty($_SESSION['avatar'] ?? '')
    ? '/uploads/avatars/' . htmlspecialchars($_SESSION['avatar'])
    : 'https://ui-avatars.com/api/?name=' . urlencode($_SESSION['username'] ?? 'U') . '&background=2563eb&color=fff&size=64';
?>
<aside class="sidebar">
    <div class="sidebar-brand">MyBlog</div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="<?php echo $current === 'dashboard.php' ? 'active' : ''; ?>">📊 Dashboard</a>
        <a href="posts.php" class="<?php echo in_array($current, ['posts.php','post_create.php','post_edit.php']) ? 'active' : ''; ?>">📝 My Posts</a>
        <a href="post_create.php">✏️ New Post</a>
        <a href="profile.php" class="<?php echo $current === 'profile.php' ? 'active' : ''; ?>">👤 Profile</a>
        <a href="logout.php" class="logout">🚪 Logout</a>
    </nav>
</aside>