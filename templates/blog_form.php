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
        <input type="text" name="search"
            placeholder="Search posts or authors..."
            value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>
</div>
 
<!-- MAIN CONTENT -->
<div class="container">
    <div class="blog-layout">
 
        <!-- POSTS -->
        <div class="blog-main">
 
            <!-- ACTIVE FILTER BANNER -->
            <?php if ($active_filter): ?>
            <div class="filter-banner">
                <span>Showing: <strong><?php echo htmlspecialchars($active_filter); ?></strong></span>
                <a href="blog.php">✕ Clear filter</a>
            </div>
            <?php endif; ?>
 
            <?php if (empty($posts)): ?>
                <div class="empty-state">
                    <p>No posts found.</p>
                    <?php if ($active_filter): ?>
                        <a href="blog.php" class="btn-primary">View all posts</a>
                    <?php elseif (isset($_SESSION['user_id'])): ?>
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
                    $excerpt     = mb_strimwidth(strip_tags($post['content']), 0, 160, '...');
                    $readingTime = max(1, ceil(str_word_count($post['content']) / 200));
                ?>
                <a href="view_post.php?slug=<?php echo htmlspecialchars($post['slug']); ?>" class="post-card">
                    <div class="post-card-body">
                        <?php if ($post['category_name']): ?>
                            <span class="card-category"><?php echo htmlspecialchars($post['category_name']); ?></span>
                        <?php endif; ?>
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
                <?php
                $base_url = 'blog.php?' . http_build_query(array_filter([
                    'search'   => $search,
                    'category' => $category_filter,
                    'tag'      => $tag_filter,
                ]));
                ?>
                <?php if ($page > 1): ?>
                    <a href="<?php echo $base_url; ?>&page=<?php echo $page - 1; ?>">← Previous</a>
                <?php endif; ?>
 
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="<?php echo $base_url; ?>&page=<?php echo $i; ?>"
                       class="<?php echo $i === $page ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
 
                <?php if ($page < $total_pages): ?>
                    <a href="<?php echo $base_url; ?>&page=<?php echo $page + 1; ?>">Next →</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
 
            <?php endif; ?>
        </div><!-- /blog-main -->
 
        <!-- SIDEBAR -->
        <aside class="blog-sidebar">
 
            <!-- CATEGORIES -->
            <div class="sidebar-card">
                <h3>Categories</h3>
                <a href="blog.php" class="sidebar-link <?php echo !$category_filter ? 'active' : ''; ?>">
                    All Posts <span class="count"><?php echo $total; ?></span>
                </a>
                <?php foreach ($cats as $cat): ?>
                    <a href="blog.php?category=<?php echo htmlspecialchars($cat['slug']); ?>"
                       class="sidebar-link <?php echo $category_filter === $cat['slug'] ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($cat['name']); ?>
                        <span class="count"><?php echo $cat['post_count']; ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
 
            <!-- POPULAR TAGS -->
            <?php if (!empty($popular_tags)): ?>
            <div class="sidebar-card">
                <h3>Tags</h3>
                <div class="tag-cloud">
                    <?php foreach ($popular_tags as $tag): ?>
                        <a href="blog.php?tag=<?php echo htmlspecialchars($tag['slug']); ?>"
                           class="tag-badge <?php echo $tag_filter === $tag['slug'] ? 'active' : ''; ?>">
                            #<?php echo htmlspecialchars($tag['name']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
 
            <!-- WRITE A POST CTA -->
            <?php if (isset($_SESSION['user_id'])): ?>
            <div class="sidebar-card cta-card">
                <h3>Got something to say?</h3>
                <p>Share your thoughts with the world.</p>
                <a href="post_create.php" class="btn-primary">Write a Post</a>
            </div>
            <?php endif; ?>
 
        </aside>
 
    </div><!-- /blog-layout -->
</div><!-- /container -->
 
</body>
</html>