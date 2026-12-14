<?php
/**
 * create.php - CREATE: show the Add Book form, validate on the server,
 * and insert with a prepared statement.
 */
session_start();
require_once 'db.php';
require_once 'helpers.php';

// Allowed values for the dropdowns (also used for server-side validation).
$genres    = get_genres();
$languages = get_languages();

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

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your form session expired or is invalid. Please try submitting again.';
    } else {
        // 2. Validate (the rules are in helpers.php, shared with edit.php).
        $errors = validate_book($old);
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
            redirect_with_message('success', 'Book "' . $old['title'] . '" was added successfully.');
        } catch (PDOException $e) {
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle   = 'Add Book';
$activePage  = 'add';
$bannerLabel = 'New Arrival';
$bannerTitle = 'Add a New Book';
$bannerText  = 'Fill in the details below to put a new book on the shelf.';
require 'header.php';
?>

    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

            <div class="card">
                <div class="card-body p-4">
                    <h2 class="h4 mb-1">Book Details</h2>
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
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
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

<?php require 'footer.php'; ?>