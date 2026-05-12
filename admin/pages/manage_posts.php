<?php
include '../includes/db.php';

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM posts WHERE id=$id");
    echo "<p style='color:green;'>Post deleted!</p>";
}

// FETCH POSTS
$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
?>

<div class="card">
    <h2>Manage Posts</h2>

    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th>Title</th>
            <th>Page</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['title'] ?></td>
            <td><?= $row['page_slug'] ?></td>
            <td>
                <a href="?page=manage_posts&delete=<?= $row['id'] ?>" onclick="return confirm('Delete this post?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>