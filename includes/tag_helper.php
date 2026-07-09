<?php

function saveTagsForPost(mysqli $conn, int $post_id, string $tags_input): void {
    // remove existing tags for this post
    $del = $conn->prepare("DELETE FROM post_tags WHERE post_id = ?");
    $del->bind_param("i", $post_id);
    $del->execute();
    $del->close();

    if (empty(trim($tags_input))) return;

    $tag_names = array_unique(array_map('trim', explode(',', $tags_input)));

    foreach ($tag_names as $name) {
        if (empty($name) || strlen($name) > 50) continue;

        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-'));

        // insert tag if it doesn't exist
        $ins = $conn->prepare("INSERT IGNORE INTO tags (name, slug) VALUES (?, ?)");
        $ins->bind_param("ss", $name, $slug);
        $ins->execute();
        $ins->close();

        // get tag id
        $t = $conn->prepare("SELECT id FROM tags WHERE slug = ?");
        $t->bind_param("s", $slug);
        $t->execute();
        $tag = $t->get_result()->fetch_assoc();
        $t->close();

        if ($tag) {
            $pt = $conn->prepare("INSERT IGNORE INTO post_tags (post_id, tag_id) VALUES (?, ?)");
            $pt->bind_param("ii", $post_id, $tag['id']);
            $pt->execute();
            $pt->close();
        }
    }
}

function getTagsForPost(mysqli $conn, int $post_id): array {
    $stmt = $conn->prepare("
        SELECT t.name, t.slug FROM tags t
        JOIN post_tags pt ON pt.tag_id = t.id
        WHERE pt.post_id = ?
        ORDER BY t.name ASC
    ");
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    $tags = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $tags;
}