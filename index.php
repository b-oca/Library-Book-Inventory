<?php
/**
 * index.php - READ: fetch every saved book and display it in a responsive table.
 */
session_start();
require_once 'db.php';

// One-time success message set by create.php after a successful insert.
$success = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_success']);

$error = null;
$books = [];

try {
    $stmt  = $pdo->query('SELECT id, title, genre, language, year_of_release, created_at
                          FROM books
                          ORDER BY id DESC');   // newest first
    $books = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = 'Unable to load book records right now.';
}

/** Short helper to escape output (prevents XSS). */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Book Records | Library Book Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-sm navbar-dark app-navbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">Library Book Inventory</a>
        <div class="navbar-nav ms-auto flex-row gap-3">
            <a class="nav-link active" href="index.php">Book Records</a>
            <a class="nav-link" href="create.php">Add Book</a>
        </div>
    </div>
</nav>

<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">Book Records
            <span class="badge text-bg-secondary align-middle"><?= count($books) ?></span>
        </h1>
        <a href="create.php" class="btn btn-primary">+ Add Book</a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= e($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Title</th>
                        <th scope="col">Genre</th>
                        <th scope="col">Language</th>
                        <th scope="col">Year of Release</th>
                        <th scope="col">Date Added</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($books)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No records found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><?= (int) $book['id'] ?></td>
                            <td><?= e($book['title']) ?></td>
                            <td><?= e($book['genre']) ?></td>
                            <td><?= e($book['language']) ?></td>
                            <td><?= (int) $book['year_of_release'] ?></td>
                            <td><?= e(date('M d, Y h:i A', strtotime($book['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>