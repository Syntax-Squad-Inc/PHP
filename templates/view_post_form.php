<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> — MyBlog</title>
    <link rel="stylesheet" href="css/view_post.css">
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

<!-- ARTICLE -->
<div class="page-wrap">
    <main class="article-main">

        <!-- POST HEADER -->
        <article class="article">
            <header class="article-header">
                <div class="article-meta-top">
                    <span class="reading-time"><?php echo $readingTime; ?> min read</span>
                    <span class="dot">·</span>
                    <span><?php echo date('d F Y', strtotime($post['created_at'])); ?></span>
                    <span class="dot">·</span>
                    <span><?php echo number_format($post['views']); ?> views</span>
                </div>
                <h1 class="article-title"><?php echo htmlspecialchars($post['title']); ?></h1>
                <div class="article-author">
                    <img src="<?php echo $authorAvatar; ?>" alt="<?php echo htmlspecialchars($authorName); ?>">
                    <div>
                        <p class="author-name"><?php echo htmlspecialchars($authorName); ?></p>
                        <p class="author-handle">@<?php echo htmlspecialchars($post['username']); ?></p>
                    </div>
                </div>
            </header>

            <div class="article-body">
                <?php echo nl2br(htmlspecialchars($post['content'])); ?>
            </div>
        </article>

        <!-- AUTHOR BIO -->
        <div class="author-card">
            <img src="<?php echo $authorAvatar; ?>" alt="<?php echo htmlspecialchars($authorName); ?>">
            <div>
                <p class="author-card-name">Written by <?php echo htmlspecialchars($authorName); ?></p>
                <?php if ($post['author_bio']): ?>
                    <p class="author-card-bio"><?php echo htmlspecialchars($post['author_bio']); ?></p>
                <?php else: ?>
                    <p class="author-card-bio">No bio yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- COMMENTS -->
        <section class="comments" id="comments">
            <h2>Comments (<?php echo count($comments); ?>)</h2>

            <?php if (isset($_SESSION['user_id'])): ?>
                <!-- COMMENT FORM -->
                <form method="POST" action="view_post.php?slug=<?php echo htmlspecialchars($slug); ?>#comments" class="comment-form">
                    <?php foreach ($comment_errors as $e): ?>
                        <p class="alert error"><?php echo htmlspecialchars($e); ?></p>
                    <?php endforeach; ?>
                    <textarea name="comment" placeholder="Share your thoughts..." rows="4" maxlength="1000"></textarea>
                    <button type="submit">Post Comment</button>
                </form>
            <?php else: ?>
                <p class="login-to-comment">
                    <a href="login.php">Log in</a> or <a href="register.php">register</a> to leave a comment.
                </p>
            <?php endif; ?>

            <!-- COMMENTS LIST -->
            <?php if (empty($comments)): ?>
                <p class="no-comments">No comments yet. Be the first!</p>
            <?php else: ?>
                <div class="comments-list">
                    <?php foreach ($comments as $c):
                        $cAvatar = !empty($c['avatar'])
                            ? '/uploads/avatars/' . htmlspecialchars($c['avatar'])
                            : 'https://ui-avatars.com/api/?name=' . urlencode($c['username']) . '&background=e2e8f0&color=64748b&size=40';
                        $cName = $c['full_name'] ?: $c['username'];
                    ?>
                    <div class="comment">
                        <img src="<?php echo $cAvatar; ?>" alt="<?php echo htmlspecialchars($cName); ?>" class="comment-avatar">
                        <div class="comment-body">
                            <div class="comment-header">
                                <strong><?php echo htmlspecialchars($cName); ?></strong>
                                <span class="comment-time"><?php echo date('d M Y · H:i', strtotime($c['created_at'])); ?></span>
                            </div>
                            <p><?php echo nl2br(htmlspecialchars($c['content'])); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

    </main>

    <!-- SIDEBAR -->
    <aside class="article-sidebar">

        <!-- RELATED POSTS -->
        <?php if (!empty($related)): ?>
        <div class="sidebar-card">
            <h3>More from <?php echo htmlspecialchars($authorName); ?></h3>
            <?php foreach ($related as $r): ?>
            <a href="view_post.php?slug=<?php echo htmlspecialchars($r['slug']); ?>" class="related-post">
                <p class="related-title"><?php echo htmlspecialchars($r['title']); ?></p>
                <p class="related-meta"><?php echo date('d M Y', strtotime($r['created_at'])); ?> · <?php echo number_format($r['views']); ?> views</p>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- BACK TO BLOG -->
        <div class="sidebar-card">
            <h3>Explore</h3>
            <a href="blog.php" class="explore-link">← All Posts</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="post_create.php" class="explore-link">✏️ Write a Post</a>
                <a href="dashboard.php" class="explore-link">📊 Dashboard</a>
            <?php endif; ?>
        </div>

    </aside>
</div>

</body>
</html>