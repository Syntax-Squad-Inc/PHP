<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog — MyBlog</title>
    <link rel="stylesheet" href="css/blog.css">
</head>
<body>

<!-- NAV -->
<header class="nav">
    <a href="blog.php" class="nav-brand">MyBlog</a>
    <div class="nav-links">
        <a href="blog.php">Blog</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php" class="btn-nav">Register</a>
        <?php endif; ?>
    </div>
</header>

<!-- HERO -->
<div class="hero">
    <h1>MyBlog</h1>
    <p>Stories, ideas, and thoughts worth sharing.</p>
    <form method="GET" action="blog.php" class="hero-search">
        <input type="text" name="search" placeholder="Search posts or authors..."
            value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>
</div>

<!-- POSTS -->
<div class="container">
    <?php if ($search): ?>
        <p class="search-results">
            <?php echo $total; ?> result<?php echo $total !== 1 ? 's' : ''; ?> for
            "<strong><?php echo htmlspecialchars($search); ?></strong>"
            — <a href="blog.php">Clear</a>
        </p>
    <?php endif; ?>

    <?php if (empty($posts)): ?>
        <div class="empty-state">
            <p>No posts found.</p>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="post_create.php" class="btn-primary">Write the first post</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
    <div class="posts-grid">
        <?php foreach ($posts as $post):
            $authorName   = $post['full_name'] ?: $post['username'];
            $authorAvatar = !empty($post['avatar'])
                ? '/uploads/avatars/' . htmlspecialchars($post['avatar'])
                : 'https://ui-avatars.com/api/?name=' . urlencode($authorName) . '&background=e2e8f0&color=64748b&size=40';
            $excerpt      = mb_strimwidth(strip_tags($post['content']), 0, 160, '...');
            $readingTime  = max(1, ceil(str_word_count($post['content']) / 200));
        ?>
        <a href="view_post.php?slug=<?php echo htmlspecialchars($post['slug']); ?>" class="post-card">
            <div class="post-card-body">
                <h2><?php echo htmlspecialchars($post['title']); ?></h2>
                <p class="excerpt"><?php echo htmlspecialchars($excerpt); ?></p>
            </div>
            <div class="post-card-footer">
                <div class="post-author">
                    <img src="<?php echo $authorAvatar; ?>" alt="<?php echo htmlspecialchars($authorName); ?>">
                    <span><?php echo htmlspecialchars($authorName); ?></span>
                </div>
                <div class="post-stats">
                    <span><?php echo date('d M Y', strtotime($post['created_at'])); ?></span>
                    <span class="dot">·</span>
                    <span><?php echo $readingTime; ?> min read</span>
                    <span class="dot">·</span>
                    <span>💬 <?php echo $post['comment_count']; ?></span>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- PAGINATION -->
    <?php if ($total_pages > 1): ?>
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">← Previous</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>"
               class="<?php echo $i === $page ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>

        <?php if ($page < $total_pages): ?>
            <a href="?page=<?php echo $page + 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">Next →</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>

</body>
</html>