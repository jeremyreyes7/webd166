<?php

declare(strict_types=1);
require_once __DIR__ . '/db.php';

$message = '';
$id = valid_id(
    ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'
    ? ($_POST['id'] ?? null)
    : ($_GET['id'] ?? null)
);
$title = '';
$entry = '';
$showForm = false;
$token = csrf_token();

if ($id === null) {
    http_response_code(400);
    $message = 'A valid blog entry ID is required.';
} elseif (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {

    $title = trim((string) ($_POST['title'] ?? ''));
    $entry = trim((string) ($_POST['entry'] ?? ''));
    $showForm = true;

    if (!csrf_valid($_POST['csrf_token'] ?? null)) {
        http_response_code(400);
        $message = 'The form expired. Refresh and try again.';
    } elseif ($title === '' || $entry === '' || title_too_long($title)) {
        $message = 'Enter a title (up to 100 characters) and an entry.';
    } else {
        try {
            $dbc = db_connect();

            $stmt = $dbc->prepare(
                'UPDATE entries 
            SET title = ?, 
            entry = ? 
            WHERE id = ? LIMIT 1'
            );

            $stmt->bind_param('ssi', $title, $entry, $id);

            $stmt->execute();
            $stmt->close();
            $dbc->close();

            header('Location: view_entries.php?updated=1', true, 303);
            exit;

        } catch (mysqli_sql_exception $error) {
            log_database_error($error);
            http_response_code(500);
            $message = 'Unable to update the blog entry.';
        }
    }
} else {

    try {
        $dbc = db_connect();

        $stmt = $dbc->prepare(
            'SELECT title, entry FROM entries WHERE id = ?'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $result->free();
        $stmt->close();

        $dbc->close();
        if ($row === null) {
            $message = 'Unable to locate the blog entry.';
        } else {
            $title = (string) $row['title'];
            $entry = (string) $row['entry'];
            $showForm = true;
        }
    } catch (mysqli_sql_exception $error) {
        log_database_error($error);
        http_response_code(500);
        $message = 'Unable to retrieve the blog entry.';
    }
}
?>
<!doctype html>
<!-- Jeremy Reyes -->
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit a Blog Entry</title>
    <link rel="stylesheet" href="blog.css">
</head>

<body>
    <main>
        <h1>Edit a Blog Entry</h1>
        <p><a href="view_entries.php">Back to entries</a></p>

        <?php if ($message !== ''): ?>
            <p class="error" role="alert"><?= e($message) ?></p>
        <?php endif; ?>

        <?php if ($showForm && $id !== null): ?>
            <form method="post">
                <input type="hidden" name="id" value="<?= (int) $id ?>">
                <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                <label for="title">Entry title</label>
                <input id="title" type="text" name="title" maxlength="100" value="<?= e($title) ?>" required>

                <label for="entry">Entry text</label>
                <textarea id="entry" name="entry" rows="6" required><?= e($entry) ?></textarea>

                <!-- TODO 5: Identify which existing helper makes these fields safe
                 to display, and why the input values remain visible on errors. -->

                <!-- 5: e helper via htmlspecialchars makes the fields safe. The input values remain visible because the variables are populated from $_POST which is reflected back into the HTML-->

                <div class="actions"></div>
                <div class="actions">
                    <button type="submit">Update this entry</button>
                    <a href="view_entries.php">Cancel</a>
                </div>
            </form>
        <?php endif; ?>
    </main>
</body>

</html>