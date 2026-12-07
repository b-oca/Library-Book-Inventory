<?php
/**
 * create.php - CREATE: show the Add Book form, validate on the server,
 * and insert with a prepared statement.
 */
session_start();
require_once 'db.php';

// Allowed values for the dropdowns (also used for server-side validation).
$genres    = ['Fiction', 'Non-Fiction', 'Fantasy', 'Science', 'History', 'Biography', 'Mystery', 'Romance', 'Technology', 'Other'];
$languages = ['English', 'Filipino', 'Spanish', 'French', 'Japanese', 'Chinese', 'Korean', 'German', 'Other'];

$currentYear = (int) date('Y');
$minYear     = 1000;

$errors = [];
$old    = ['title' => '', 'genre' => '', 'language' => '', 'year_of_release' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Read input (trim text; never trust the browser).
    $old['title']           = trim($_POST['title'] ?? '');
    $old['genre']           = trim($_POST['genre'] ?? '');
    $old['language']        = trim($_POST['language'] ?? '');
    $old['year_of_release'] = trim($_POST['year_of_release'] ?? '');

    // 2. Validate.
    if ($old['title'] === '') {
        $errors[] = 'Title is required.';
    } elseif (mb_strlen($old['title']) > 150) {
        $errors[] = 'Title must not exceed 150 characters.';
    }

    if ($old['genre'] === '') {
        $errors[] = 'Genre is required.';
    } elseif (!in_array($old['genre'], $genres, true)) {
        $errors[] = 'Please choose a valid genre from the list.';
    }

    if ($old['language'] === '') {
        $errors[] = 'Language is required.';
    } elseif (!in_array($old['language'], $languages, true)) {
        $errors[] = 'Please choose a valid language from the list.';
    }

    if ($old['year_of_release'] === '') {
        $errors[] = 'Year of Release is required.';
    } elseif (filter_var($old['year_of_release'], FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Year of Release must be a whole number (e.g., 2015).';
    } elseif ((int) $old['year_of_release'] < $minYear || (int) $old['year_of_release'] > $currentYear) {
        $errors[] = "Year of Release must be between {$minYear} and {$currentYear}.";
    }

    // 3. Insert only if there are no errors.
    if (empty($errors)) {
        try {
            $sql  = 'INSERT INTO books (title, genre, language, year_of_release)
                     VALUES (:title, :genre, :language, :year)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':title'    => $old['title'],
                ':genre'    => $old['genre'],
                ':language' => $old['language'],
                ':year'     => (int) $old['year_of_release'],
            ]);

            // Success message is passed to index.php through the session (flash message).
            $_SESSION['flash_success'] = 'Book "' . $old['title'] . '" was added successfully.';
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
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
    <title>Add Book | Library Book Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-sm navbar-dark app-navbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">Library Book Inventory</a>
        <div class="navbar-nav ms-auto flex-row gap-3">
            <a class="nav-link" href="index.php">Book Records</a>
            <a class="nav-link active" href="create.php">Add Book</a>
        </div>
    </div>
</nav>

<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h4 mb-1">Add a New Book</h1>
                    <p class="text-muted small">Fields marked <span class="text-danger">*</span> are required.</p>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger" role="alert">
                            <strong>Please fix the following:</strong>
                            <ul class="mb-0 mt-1">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= e($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="create.php" novalidate>
                        <div class="mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title"
                                   maxlength="150" value="<?= e($old['title']) ?>"
                                   placeholder="e.g., Noli Me Tangere">
                        </div>

                        <div class="mb-3">
                            <label for="genre" class="form-label">Genre <span class="text-danger">*</span></label>
                            <select class="form-select" id="genre" name="genre">
                                <option value="">-- Select genre --</option>
                                <?php foreach ($genres as $g): ?>
                                    <option value="<?= e($g) ?>" <?= $old['genre'] === $g ? 'selected' : '' ?>><?= e($g) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="language" class="form-label">Language <span class="text-danger">*</span></label>
                            <select class="form-select" id="language" name="language">
                                <option value="">-- Select language --</option>
                                <?php foreach ($languages as $l): ?>
                                    <option value="<?= e($l) ?>" <?= $old['language'] === $l ? 'selected' : '' ?>><?= e($l) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="year_of_release" class="form-label">Year of Release <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="year_of_release" name="year_of_release"
                                   min="<?= $minYear ?>" max="<?= $currentYear ?>"
                                   value="<?= e($old['year_of_release']) ?>"
                                   placeholder="e.g., 2015">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Save Book</button>
                            <a href="index.php" class="btn btn-outline-secondary">View Records</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</main>

</body>
</html>