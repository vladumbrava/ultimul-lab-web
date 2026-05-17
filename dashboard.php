<?php
session_start();
require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/db.php';

$result = $conn->query("SELECT id, title, category, created_at FROM news ORDER BY created_at DESC");
$newsList = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="container">
    <div class="dashboard-header">
        <h2>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></h2>
        <div class="header-actions">
            <a href="/edit.php" class="btn">+ Add News</a>
            <a href="/logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </div>

    <table>
        <thead>
        <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($newsList as $news): ?>
            <tr>
                <td><?= htmlspecialchars($news['title']) ?></td>
                <td><?= htmlspecialchars($news['category']) ?></td>
                <td><?= htmlspecialchars($news['created_at']) ?></td>
                <td>
                    <a href="/edit.php?id=<?= $news['id'] ?>" class="btn btn-small">Edit</a>
                    <button
                        class="btn btn-small btn-danger"
                        onclick="deleteNews(<?= $news['id'] ?>, this)">
                        Delete
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
    function deleteNews(id, btn) {
        if (!confirm("Are you sure you want to delete this news item?")) return;

        fetch(`/api/delete_news.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    btn.closest('tr').remove();
                } else {
                    alert("Failed to delete: " + data.message);
                }
            })
            .catch(() => alert("Something went wrong."));
    }
</script>
</body>
</html>