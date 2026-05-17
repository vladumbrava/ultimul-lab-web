<?php
session_start();
require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/db.php';

$news = null;
$errors = [];
$isEdit = isset($_GET['id']);

// Load existing news if edit mode
if ($isEdit) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM news WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $news = $result->fetch_assoc();
    $stmt->close();

    if (!$news) {
        header("Location: /dashboard.php");
        exit();
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title'] ?? '');
    $body     = trim($_POST['body'] ?? '');
    $producer = trim($_POST['producer'] ?? '');
    $category = $_POST['category'] ?? '';
    $id       = intval($_POST['id'] ?? 0);

    $validCategories = ['politics', 'society', 'health', 'technology', 'sports', 'culture'];

    // Validation — collect all errors at once
    if (empty($title)) {
        $errors['title'] = "Title is required.";
    } elseif (strlen($title) < 3) {
        $errors['title'] = "Title must be at least 3 characters.";
    } elseif (strlen($title) > 255) {
        $errors['title'] = "Title must be under 255 characters.";
    }

    if (empty($producer)) {
        $errors['producer'] = "Producer is required.";
    } elseif (strlen($producer) < 3) {
        $errors['producer'] = "Producer must be at least 3 characters.";
    }

    if (empty($category) || !in_array($category, $validCategories)) {
        $errors['category'] = "Please select a valid category.";
    }

    if (empty($body)) {
        $errors['body'] = "Content is required.";
    } elseif (strlen($body) < 10) {
        $errors['body'] = "Content must be at least 10 characters.";
    }

    if (empty($errors)) {
        if ($id > 0) {
            // UPDATE
            $stmt = $conn->prepare("UPDATE news SET title=?, body=?, producer=?, category=? WHERE id=?");
            $stmt->bind_param("ssssi", $title, $body, $producer, $category, $id);
        } else {
            // INSERT
            $stmt = $conn->prepare("INSERT INTO news (title, body, producer, category) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $title, $body, $producer, $category);
        }

        $stmt->execute();
        $stmt->close();

        header("Location: /dashboard.php");
        exit();
    }
}

$categories = ['politics', 'society', 'health', 'technology', 'sports', 'culture'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $isEdit ? 'Edit News' : 'Add News' ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="form-container">
    <div class="form-header">
        <h2><?= $isEdit ? 'Edit News' : 'Add News' ?></h2>
        <a href="/dashboard.php" class="btn btn-secondary">← Back</a>
    </div>

    <form method="POST" action="/edit.php">
        <!-- Hidden ID — present only in edit mode -->
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= $news['id'] ?>">
        <?php endif; ?>

        <label for="title">Title</label>
        <?php if (!empty($errors['title'])): ?>
            <span class="field-error"><?= htmlspecialchars($errors['title']) ?></span>
        <?php endif; ?>
        <input
                type="text"
                id="title"
                name="title"
                maxlength="255"
                value="<?= htmlspecialchars($_POST['title'] ?? $news['title'] ?? '') ?>"
                required>

        <label for="producer">Producer</label>
        <?php if (!empty($errors['producer'])): ?>
            <span class="field-error"><?= htmlspecialchars($errors['producer']) ?></span>
        <?php endif; ?>
        <input
                type="text"
                id="producer"
                name="producer"
                value="<?= htmlspecialchars($_POST['producer'] ?? $news['producer'] ?? '') ?>"
                required>

        <label for="category">Category</label>
        <?php if (!empty($errors['category'])): ?>
            <span class="field-error"><?= htmlspecialchars($errors['category']) ?></span>
        <?php endif; ?>
        <select id="category" name="category" required>
            <option value="">-- Select category --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat ?>"
                        <?= ($cat === ($_POST['category'] ?? $news['category'] ?? '')) ? 'selected' : '' ?>>
                    <?= ucfirst($cat) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="body">Content</label>
        <?php if (!empty($errors['body'])): ?>
            <span class="field-error"><?= htmlspecialchars($errors['body']) ?></span>
        <?php endif; ?>
        <textarea id="body" name="body" rows="10" required><?= htmlspecialchars($_POST['body'] ?? $news['body'] ?? '') ?></textarea>

        <button type="submit" class="btn">
            <?= $isEdit ? 'Save Changes' : 'Publish News' ?>
        </button>
    </form>
</div>
</body>
</html>