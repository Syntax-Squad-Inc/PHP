<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Post — <?php echo htmlspecialchars($post['title']); ?></title>
    <link rel="stylesheet" href="css/posts.css">
</head>
<body>
<div class="layout">
    <?php include 'templates/sidebar.php'; ?>
    <main class="main">
 
        <div class="page-header">
            <div>
                <h1>Edit Post</h1>
                <p class="subtext">
                    <?php if ($post['status'] === 'published'): ?>
                        Published ·
                        <a href="view_post.php?slug=<?php echo htmlspecialchars($post['slug']); ?>" target="_blank">
                            View post →
                        </a>
                    <?php else: ?>
                        Draft
                    <?php endif; ?>
                </p>
            </div>
            <a href="posts.php" class="btn-secondary">← Back to Posts</a>
        </div>
 
        <?php if ($success): ?>
            <p class="alert success"><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>
        <?php foreach ($errors as $e): ?>
            <p class="alert error"><?php echo htmlspecialchars($e); ?></p>
        <?php endforeach; ?>
 
        <form method="POST" action="post_edit.php?id=<?php echo $post_id; ?>">
            <div class="editor-layout">
 
                <!-- EDITOR -->
                <div class="editor-main">
                    <input type="text" name="title" class="title-input"
                        value="<?php echo htmlspecialchars($post['title']); ?>" required>
                    <textarea name="content" class="content-input"><?php echo htmlspecialchars($post['content']); ?></textarea>
                </div>
 
                <!-- SIDEBAR -->
                <div class="editor-sidebar">
                    <div class="meta-card">
                        <h3>Publish</h3>
 
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status">
                                <option value="draft" <?php echo $post['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                                <option value="published" <?php echo $post['status'] === 'published' ? 'selected' : ''; ?>>Published</option>
                            </select>
                        </div>
 
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category_id">
                                <option value="">— No category —</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"
                                    <?php echo ($post['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
 
                        <div class="form-group">
                            <label>Tags <span class="hint-inline">comma separated</span></label>
                            <input type="text" name="tags"
                                value="<?php echo htmlspecialchars($tags_csv); ?>"
                                placeholder="php, web, tutorial">
                            <p class="field-hint">e.g. php, web development, tutorial</p>
                        </div>
 
                        <p class="meta-info">Views: <strong><?php echo number_format($post['views']); ?></strong></p>
                        <p class="meta-info">Created: <strong><?php echo date('d M Y', strtotime($post['created_at'])); ?></strong></p>
                        <p class="meta-info">Updated: <strong><?php echo date('d M Y', strtotime($post['updated_at'])); ?></strong></p>
 
                        <div class="editor-actions">
                            <button type="submit" name="status" value="draft" class="btn-draft">Save Draft</button>
                            <button type="submit" name="status" value="published" class="btn-publish">Update</button>
                        </div>
                    </div>
 
                    <!-- DANGER ZONE -->
                    <div class="meta-card danger-zone">
                        <h3>Danger Zone</h3>
                        <form method="POST" action="post_edit.php?id=<?php echo $post_id; ?>"
                            onsubmit="return confirm('Are you sure you want to delete this post? This cannot be undone.')">
                            <button type="submit" name="delete" value="1" class="btn-delete">Delete Post</button>
                        </form>
                    </div>
 
                </div>
            </div>
        </form>
 
        <!-- COMMENTS -->
        <?php if (!empty($comments)): ?>
        <div class="comments-section">
            <h2>Comments (<?php echo count($comments); ?>)</h2>
            <?php foreach ($comments as $c): ?>
            <div class="comment-item">
                <div class="comment-meta">
                    <strong><?php echo htmlspecialchars($c['username']); ?></strong>
                    <span><?php echo date('d M Y · H:i', strtotime($c['created_at'])); ?></span>
                </div>
                <p><?php echo nl2br(htmlspecialchars($c['content'])); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
 
    </main>
</div>
</body>
</html>