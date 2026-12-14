<?php
/**
 * delete.php - DELETE in two steps:
 *   Step 1 (GET)  : show a confirmation page. Nothing is deleted here.
 *   Step 2 (POST) : the user pressed "Yes, Delete", so remove the book
 *                   with a prepared DELETE statement.
 * Deleting only happens through POST, never through a plain link.
 */
session_start();
require_once 'db.php';
require_once 'helpers.php';

// ---------- STEP 2: the confirmation form was submitted (POST) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        redirect_with_message('error', 'Your delete request session expired or is invalid. Please try again.');
    }

    $id = clean_id($_POST['id'] ?? '');
    if ($id === null) {
        redirect_with_message('error', 'Invalid book id.');
    }

    try {
        // Make sure the book still exists before deleting.
        $book = find_book($pdo, $id);
        if ($book === null) {
            redirect_with_message('error', 'That book was not found. It may have been deleted already.');
        }

        // The id in the WHERE part makes sure ONLY this book is removed.
        $stmt = $pdo->prepare('DELETE FROM books WHERE id = :id');
        $stmt->execute([':id' => $id]);

        if ($stmt->rowCount() === 0) {
            redirect_with_message('error', 'That book was not found. It may have been deleted already.');
        }

        redirect_with_message('success', 'Book "' . $book['title'] . '" was deleted.');
    } catch (PDOException $e) {
        redirect_with_message('error', 'The book could not be deleted. Please try again.');
    }
}

// ---------- STEP 1: show the confirmation page (GET) ----------
$id = clean_id($_GET['id'] ?? '');
if ($id === null) {
    redirect_with_message('error', 'Invalid book id.');
}

try {
    $book = find_book($pdo, $id);
} catch (PDOException $e) {
    redirect_with_message('error', 'Unable to load that book right now.');
}
if ($book === null) {
    redirect_with_message('error', 'That book was not found. It may have been deleted already.');
}

$pageTitle   = 'Delete Book';
$activePage  = '';
$bannerLabel = 'Confirm Removal';
$bannerTitle = 'Delete Book';
$bannerText  = 'Please confirm before removing this book from the shelf.';
require 'header.php';
?>

    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

            <div class="card">
                <div class="card-body p-4">
                    <div class="alert alert-warning" role="alert">
                        <strong>Are you sure you want to delete this book?</strong><br>
                        This cannot be undone.
                    </div>

                    <dl class="book-details">
                        <dt>Book ID</dt>
                        <dd><?= (int) $book['id'] ?></dd>
                        <dt>Title</dt>
                        <dd><?= e($book['title']) ?></dd>
                        <dt>Genre</dt>
                        <dd><?= e($book['genre']) ?></dd>
                        <dt>Language</dt>
                        <dd><?= e($book['language']) ?></dd>
                        <dt>Year of Release</dt>
                        <dd><?= (int) $book['year_of_release'] ?></dd>
                    </dl>

                    <form method="post" action="delete.php" class="d-flex gap-2">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="id" value="<?= (int) $book['id'] ?>">
                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                        <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
                    </form>
                </div>
            </div>

        </div>
    </div>

<?php require 'footer.php'; ?>