<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="layout">
    <aside class="sidebar">
        <div class="sidebar-brand">MyBlog</div>
        <div class="sidebar-user">
            <img src="<?php echo $avatarUrl; ?>" alt="avatar">
            <div>
                <p class="sidebar-name"><?php echo htmlspecialchars($displayName); ?></p>
                <p class="sidebar-role">Author</p>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="posts.php">My Posts</a>
            <a href="post_create.php">New Post</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php" class="logout">Logout</a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- GREETING -->
        <div class="page-header">
            <div>
                <h1><?php echo $greeting; ?>, <?php echo htmlspecialchars($displayName); ?>!</h1>
                <p class="subtext">Here's what's happening with your blog today.</p>
            </div>
            <a href="post_create.php" class="btn-primary">+ New Post</a>
        </div>

        <!-- STATS -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon posts">✏️</div>
                <div>
                    <p class="stat-value"><?php echo $stats['total_posts']; ?></p>
                    <p class="stat-label">Total Posts</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon published">✅</div>
                <div>
                    <p class="stat-value"><?php echo $stats['published']; ?></p>
                    <p class="stat-label">Published</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon drafts">📝</div>
                <div>
                    <p class="stat-value"><?php echo $stats['drafts']; ?></p>
                    <p class="stat-label">Drafts</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon views">👁️</div>
                <div>
                    <p class="stat-value"><?php echo number_format($stats['total_views']); ?></p>
                    <p class="stat-label">Total Views</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon comments">💬</div>
                <div>
                    <p class="stat-value"><?php echo $stats['total_comments']; ?></p>
                    <p class="stat-label">Comments</p>
                </div>
            </div>
        </div>

        <div class="two-col">

            <!-- RECENT POSTS -->
            <div class="card">
                <div class="card-header">
                    <h2>Recent Posts</h2>
                    <a href="posts.php">View all →</a>
                </div>
                <?php if (empty($recent_posts)): ?>
                    <div class="empty-state">
                        <p>No posts yet.</p>
                        <a href="post_create.php" class="btn-primary">Write your first post</a>
                    </div>
                <?php else: ?>
                <table class="posts-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recent_posts as $post): ?>
                        <tr>
                            <td><a href="post_edit.php?id=<?php echo $post['id']; ?>"><?php echo htmlspecialchars($post['title']); ?></a></td>
                            <td><span class="badge <?php echo $post['status']; ?>"><?php echo ucfirst($post['status']); ?></span></td>
                            <td><?php echo number_format($post['views']); ?></td>
                            <td><?php echo date('d M Y', strtotime($post['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>

            <!-- RIGHT COLUMN -->
            <div class="right-col">

                <!-- QUICK LINKS -->
                <div class="card">
                    <div class="card-header"><h2>Quick Actions</h2></div>
                    <div class="quick-links">
                        <a href="post_create.php" class="quick-link">
                            <span class="ql-icon">✏️</span>
                            <span>Write New Post</span>
                        </a>
                        <a href="posts.php" class="quick-link">
                            <span class="ql-icon">📋</span>
                            <span>Manage Posts</span>
                        </a>
                        <a href="profile.php?edit=1" class="quick-link">
                            <span class="ql-icon">👤</span>
                            <span>Edit Profile</span>
                        </a>
                        <a href="profile.php" class="quick-link">
                            <span class="ql-icon">🔍</span>
                            <span>View Profile</span>
                        </a>
                    </div>
                </div>

                <!-- RECENT ACTIVITY -->
                <div class="card">
                    <div class="card-header"><h2>Recent Activity</h2></div>
                    <?php if (empty($recent_comments)): ?>
                        <p class="empty-text">No comments on your posts yet.</p>
                    <?php else: ?>
                    <ul class="activity-feed">
                        <?php foreach ($recent_comments as $c): ?>
                        <li class="activity-item">
                            <div class="activity-icon">💬</div>
                            <div>
                                <p class="activity-text">
                                    <strong><?php echo htmlspecialchars($c['username']); ?></strong>
                                    commented on
                                    <a href="post_edit.php?id=<?php echo $c['post_id']; ?>">
                                        <?php echo htmlspecialchars($c['title']); ?>
                                    </a>
                                </p>
                                <p class="activity-time"><?php echo date('d M Y · H:i', strtotime($c['created_at'])); ?></p>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </div>

            </div><!-- /right-col -->
        </div><!-- /two-col -->

    </main>
</div>

</body>
</html>