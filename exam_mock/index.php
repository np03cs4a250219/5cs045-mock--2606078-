<?php
require __DIR__ . '/connect.php';

$ratings = ['G', 'PG', 'PG-13', 'R'];
$search  = trim($_GET['search'] ?? '');
$rating  = $_GET['rating'] ?? '';
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 5;

$sql = 'SELECT * FROM movies WHERE 1=1';
$params = [];

if ($search !== '') {
    $sql .= ' AND title LIKE ?';
    $params[] = "%$search%";
}
if (in_array($rating, $ratings, true)) {
    $sql .= ' AND rating = ?';
    $params[] = $rating;
}

$countStmt = $pdo->prepare(str_replace('SELECT *', 'SELECT COUNT(*)', $sql));
$countStmt->execute($params);
$totalPages = max(1, (int) ceil($countStmt->fetchColumn() / $perPage));

$offset = ($page - 1) * $perPage;
$sql .= " ORDER BY movieID DESC LIMIT $perPage OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$movies = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Movies</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Movies</h1>

    <p><a href="add.php">Add Movie</a></p>

    <form method="get">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search title">
        <select name="rating">
            <option value="">All</option>
            <?php foreach ($ratings as $r): ?>
                <option value="<?= $r ?>" <?= $rating === $r ? 'selected' : '' ?>><?= $r ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Search</button>
    </form>

    <div class="cards">
        <?php foreach ($movies as $movie): ?>
            <div class="card">
                <p>ID: <?= htmlspecialchars($movie['movieID']) ?></p>
                <p>Title: <?= htmlspecialchars($movie['title']) ?></p>
                <p>Rating: <?= htmlspecialchars($movie['rating']) ?></p>
                <a href="edit.php?id=<?= htmlspecialchars($movie['movieID']) ?>">Edit</a>
                <form method="post" action="delete.php">
                    <input type="hidden" name="movieID" value="<?= htmlspecialchars($movie['movieID']) ?>">
                    <button type="submit">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <p>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&rating=<?= urlencode($rating) ?>"><?= $i ?></a>
        <?php endfor; ?>
    </p>
</body>
</html>