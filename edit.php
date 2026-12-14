<?php
/**
 * edit.php - UPDATE: show a form filled with the book's current values,
 * validate the changes on the server, then save them with a prepared UPDATE.
 */
session_start();
require_once 'db.php';
require_once 'helpers.php';

$genres      = get_genres();
$languages   = get_languages();
$currentYear = (int) date('Y');
$minYear     = 1000;

// 1. Which book is being edited? Read id from POST on submit, or GET when opening the form.
//    We never trust it, so check that it is a valid positive integer first.
$rawId = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['id'] ?? $_GET['id'] ?? '')
    : ($_GET['id'] ?? '');
$id = clean_id($rawId);
if ($id === null) {
    redirect_with_message('error', 'Invalid book id.');
}

// 2. Look the book up with a prepared SELECT.
try {
    $book = find_book($pdo, $id);
} catch (PDOException $e) {
    redirect_with_message('error', 'Unable to load that book right now.');
}
if ($book === null) {
    redirect_with_message('error', 'That book was not found. It may have been deleted already.');
}

// 3. Start the form with the values saved in the database.
$errors = [];
$old = [
    'title'           => $book['title'],
    'genre'           => $book['genre'],
    'language'        => $book['language'],
    'year_of_release' => (string) $book['year_of_release'],
];

// 4. The form was submitted (POST): verify CSRF, read, validate, then update.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['title']           = trim($_POST['title'] ?? '');
    $old['genre']           = trim($_POST['genre'] ?? '');
    $old['language']        = trim($_POST['language'] ?? '');
    $old['year_of_release'] = trim($_POST['year_of_release'] ?? '');

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your form session expired or is invalid. Please try submitting again.';
    } else {
        $errors = validate_book($old);
    }

    if (empty($errors)) {
        try {
            // The id in the WHERE part makes sure ONLY this book is changed.
            $sql  = 'UPDATE books
                     SET title = :title, genre = :genre, language = :language, year_of_release = :year
                     WHERE id = :id';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':title'    => $old['title'],
                ':genre'    => $old['genre'],
                ':language' => $old['language'],
                ':year'     => (int) $old['year_of_release'],
                ':id'       => $id,
            ]);

            redirect_with_message('success', 'Book "' . $old['title'] . '" was updated successfully.');
        } catch (PDOException $e) {
            $errors[] = 'The changes could not be saved. Please try again.';
        }
    }
}

$pageTitle   = 'Edit Book';
$activePage  = '';
$bannerLabel = 'Update Record';
$bannerTitle = 'Edit Book';
$bannerText  = 'Change the details below, then press Update Book.';
require 'header.php';
?>

    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

            <div class="card">
                <div class="card-body p-4">
                    <h2 class="h4 mb-1">Editing: <?= e($book['title']) ?></h2>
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

                    <form method="post" action="edit.php?id=<?= $id ?>" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <div class="mb-3">
                            <label for="book_id" class="form-label">Book ID (cannot be changed)</label>
                            <input type="text" class="form-control" id="book_id" value="<?= $id ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title"
                                   maxlength="150" value="<?= e($old['title']) ?>">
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
                                   value="<?= e($old['year_of_release']) ?>">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update Book</button>
                            <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

<?php require 'footer.php'; ?>