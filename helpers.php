<?php
/**
 * helpers.php - small functions shared by every page.
 * Every page does: require_once 'helpers.php';
 */

/** Escape a value before printing it in HTML (prevents XSS). */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/** Allowed genres (used by the dropdown and by validation). */
function get_genres(): array
{
    return ['Fiction', 'Non-Fiction', 'Fantasy', 'Science', 'History', 'Biography', 'Mystery', 'Romance', 'Technology', 'Other'];
}

/** Allowed languages (used by the dropdown and by validation). */
function get_languages(): array
{
    return ['English', 'Filipino', 'Spanish', 'French', 'Japanese', 'Chinese', 'Korean', 'German', 'Other'];
}

/**
 * Check the values of a book (used by BOTH create.php and edit.php).
 * Returns a list of error messages. An empty list means everything is valid.
 */
function validate_book(array $data): array
{
    $errors  = [];
    $minYear = 1000;
    $maxYear = (int) date('Y');

    if ($data['title'] === '') {
        $errors[] = 'Title is required.';
    } elseif (mb_strlen($data['title']) > 150) {
        $errors[] = 'Title must not exceed 150 characters.';
    }

    if ($data['genre'] === '') {
        $errors[] = 'Genre is required.';
    } elseif (!in_array($data['genre'], get_genres(), true)) {
        $errors[] = 'Please choose a valid genre from the list.';
    }

    if ($data['language'] === '') {
        $errors[] = 'Language is required.';
    } elseif (!in_array($data['language'], get_languages(), true)) {
        $errors[] = 'Please choose a valid language from the list.';
    }

    if ($data['year_of_release'] === '') {
        $errors[] = 'Year of Release is required.';
    } elseif (filter_var($data['year_of_release'], FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Year of Release must be a whole number (e.g., 2015).';
    } elseif ((int) $data['year_of_release'] < $minYear || (int) $data['year_of_release'] > $maxYear) {
        $errors[] = "Year of Release must be between {$minYear} and {$maxYear}.";
    }

    return $errors;
}

/**
 * Turn an id from the URL or a form into a whole number of 1 or more.
 * Returns null if it is missing, not a number, or not positive.
 * (Never trust an id that comes from the browser.)
 */
function clean_id($value): ?int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

/** Find ONE book by its id with a prepared SELECT. Returns the row, or null if there is no such book. */
function find_book(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT id, title, genre, language, year_of_release
                           FROM books
                           WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $book = $stmt->fetch();

    return $book === false ? null : $book;
}

/**
 * Save a message ("flash" message), then go to another page where it is shown once.
 * $type is 'success' or 'error'.
 */
function redirect_with_message(string $type, string $message, string $page = 'index.php'): void
{
    $_SESSION['flash_' . $type] = $message;
    header('Location: ' . $page);
    exit;
}

/**
 * Return the per-session CSRF token, creating one if it does not exist yet.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Verify a submitted CSRF token against the session token in constant time.
 */
function verify_csrf_token(?string $token): bool
{
    return isset($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}