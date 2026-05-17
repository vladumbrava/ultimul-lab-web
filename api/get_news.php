<?php
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

$category  = $_GET['category'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to   = $_GET['date_to'] ?? '';

$validCategories = ['politics', 'society', 'health', 'technology', 'sports', 'culture'];

$where  = [];
$params = [];
$types  = '';

if (!empty($category) && in_array($category, $validCategories)) {
    $where[]  = "category = ?";
    $params[] = $category;
    $types   .= 's';
}

if (!empty($date_from)) {
    $where[]  = "created_at >= ?";
    $params[] = $date_from . ' 00:00:00';
    $types   .= 's';
}

if (!empty($date_to)) {
    $where[]  = "created_at <= ?";
    $params[] = $date_to . ' 23:59:59';
    $types   .= 's';
}

$sql = "SELECT id, title, body, producer, category, created_at FROM news";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
$news = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

echo json_encode($news);