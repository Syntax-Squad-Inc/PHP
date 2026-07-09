<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Posts</title>
    <link rel="stylesheet" href="css/posts.css">
</head>
<body>
<div class="layout">
    <?php include 'templates/sidebar.php'; ?>
    <main class="main">

        <div class="page-header">
            <div>
                <h1>My Posts</h1>
                <p class="subtext"><?php echo count($posts); ?> post<?php echo count($posts) !== 1 ? 's' : ''; ?> found</p>
            </div>
            <a href="post_create.php" class="btn-primary">+ New Post</a>
        </div>

        <?php if ($deleted): ?>
            <p class="alert success">Post deleted successfully.</p>
        <?php endif; ?>

        <!-- FILTERS -->
        <div class="filters">
            <div class="filter-tabs">
                <a href="posts.php" class="<?php echo $filter === 'all' ? 'active' : ''; ?>">All</a>
                <a href="posts.php?status=published" class="<?php echo $filter === 'published' ? 'active' : ''; ?>">Published</a>
                <a href="posts.php?status=draft" class="<?php echo $filter === 'draft' ? 'active' : ''; ?>">Drafts</a>
            </div>
            <form method="GET" action="posts.php" class="search-form">
                <?php if ($filter !== 'all'): ?>
                    <input type="hidden" name="status" value="<?php echo htmlspecialchars($filter); ?>">
                <?php endif; ?>
                <input type="text" name="search" placeholder="Search posts..."
                    value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
            </form>
        </div>

        <!-- POSTS TABLE -->
        <?php if (empty($posts)): ?>
            <div class="empty-state">
                <p>No posts found.</p>
                <a href="post_create.php" class="btn-primary">Write your first post</a>
            </div>
        <?php else: ?>
        <div class="card">
            <table class="posts-table full">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Views</th>
                        <th>Comments</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($posts as $post): ?>
                    <tr>
                        <td class="post-title-cell">
                            <a href="post_edit.php?id=<?php echo $post['id']; ?>">
                                <?php echo htmlspecialchars($post['title']); ?>
                            </a>
                        </td>
                        <td><span class="badge <?php echo $post['status']; ?>"><?php echo ucfirst($post['status']); ?></span></td>
                        <td><?php echo number_format($post['views']); ?></td>
                        <td><?php echo $post['comment_count']; ?></td>
                        <td><?php echo date('d M Y', strtotime($post['created_at'])); ?></td>
                        <td class="actions-cell">
                            <a href="post_edit.php?id=<?php echo $post['id']; ?>" class="action-link edit">Edit</a>
                            <a href="view_post.php?slug=<?php echo htmlspecialchars($post['slug']); ?>" class="action-link view" target="_blank">View</a>
                            <!-- <a href="view_post.php?slug=<?php echo $post['slug'] ?? $post['id']; ?>" class="action-link view" target="_blank">View</a> -->
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

    </main>
</div>
</body>
</html>