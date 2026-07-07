<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Post</title>
    <link rel="stylesheet" href="css/posts.css">
</head>
<body>
<div class="layout">
    <?php include 'templates/sidebar.php'; ?>
    <main class="main">
        <div class="page-header">
            <div>
                <h1>New Post</h1>
                <p class="subtext">Write and publish a new blog post</p>
            </div>
            <a href="posts.php" class="btn-secondary">← Back to Posts</a>
        </div>

        <?php foreach ($errors as $e): ?>
            <p class="alert error"><?php echo htmlspecialchars($e); ?></p>
        <?php endforeach; ?>

        <form method="POST" action="post_create.php">
            <div class="editor-layout">
                <div class="editor-main">
                    <input type="text" name="title" class="title-input"
                        placeholder="Post title..."
                        value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" required>
                    <textarea name="content" class="content-input"
                        placeholder="Write your post here..."><?php echo htmlspecialchars($_POST['content'] ?? ''); ?></textarea>
                </div>
                <div class="editor-sidebar">
                    <div class="meta-card">
                        <h3>Publish</h3>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status">
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                            </select>
                        </div>
                        <div class="editor-actions">
                            <button type="submit" name="status" value="draft" class="btn-draft">Save Draft</button>
                            <button type="submit" name="status" value="published" class="btn-publish">Publish</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </main>
</div>
</body>
</html>