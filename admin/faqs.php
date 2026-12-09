<?php
require_once __DIR__ . '/_admin.php';

$allowedActions = ['save', 'delete'];

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    csrf_check();

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
    $action = $_POST['action'] ?? 'save';

    try {

        // DELETE FAQ
        if ($action === 'delete') {

            if ($id <= 0) {
                $_SESSION['flash'] = 'Invalid FAQ ID.';
            } else {
                $stmt = $conn->prepare('DELETE FROM faqs WHERE id = ?');
                $stmt->bind_param('i', $id);
                $stmt->execute();

                $_SESSION['flash'] = $stmt->affected_rows > 0
                    ? 'FAQ deleted successfully.'
                    : 'FAQ not found.';
            }

        }

        // ADD OR UPDATE FAQ
        elseif ($action === 'save') {

            $question = trim($_POST['question'] ?? '');
            $answer = trim($_POST['answer'] ?? '');

            if ($question === '' || $answer === '') {

                $_SESSION['flash'] = 'Question and answer are required.';

            } elseif ($id > 0) {

                // Check whether FAQ exists
                $check = $conn->prepare('SELECT id FROM faqs WHERE id = ?');
                $check->bind_param('i', $id);
                $check->execute();

                if (!$check->get_result()->fetch_assoc()) {

                    $_SESSION['flash'] = 'FAQ not found.';

                } else {

                    $stmt = $conn->prepare(
                        'UPDATE faqs SET question = ?, answer = ? WHERE id = ?'
                    );

                    $stmt->bind_param('ssi', $question, $answer, $id);
                    $stmt->execute();

                    $_SESSION['flash'] = 'FAQ updated successfully.';
                }

            } else {

                $stmt = $conn->prepare(
                    'INSERT INTO faqs (question, answer) VALUES (?, ?)'
                );

                $stmt->bind_param('ss', $question, $answer);
                $stmt->execute();

                $_SESSION['flash'] = 'FAQ added successfully.';
            }

        } else {

            $_SESSION['flash'] = 'Invalid action.';
        }

    } catch (mysqli_sql_exception $e) {

        error_log('FAQ management error: ' . $e->getMessage());
        $_SESSION['flash'] = 'A database error occurred. Please try again.';
    }

    header('Location: faqs.php');
    exit;
}


// Load FAQ for editing
$edit = null;

if (isset($_GET['edit'])) {

    $id = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {

        $stmt = $conn->prepare('SELECT * FROM faqs WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();

        $edit = $stmt->get_result()->fetch_assoc();
    }

    if (!$edit) {
        $_SESSION['flash'] = 'FAQ not found.';
    }
}


// Search FAQs
$q = trim($_GET['q'] ?? '');
$like = '%' . $q . '%';

$stmt = $conn->prepare(
    'SELECT * FROM faqs
     WHERE question LIKE ? OR answer LIKE ?
     ORDER BY id DESC'
);

$stmt->bind_param('ss', $like, $like);
$stmt->execute();

$rows = $stmt->get_result();


// Display page
admin_header('FAQ Management');
flash_message();

echo '<section class="panel">

<form method="post">

<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">

<input type="hidden" name="action" value="save">

<input type="hidden" name="id" value="' . (int)($edit['id'] ?? 0) . '">

<label>Question</label>

<input
    name="question"
    required
    value="' . e($edit['question'] ?? '') . '"
>

<label>Answer</label>

<textarea name="answer" required>' .
e($edit['answer'] ?? '') .
'</textarea>

<button type="submit">Save FAQ</button>

</form>

</section>';


echo '<section class="panel">

<form method="get" class="inline">

<input
    name="q"
    placeholder="Search FAQs"
    value="' . e($q) . '"
>

<button type="submit">Search</button>

<a class="btn" href="faqs.php">Clear</a>

</form>

<table>

<tr>
    <th>Question</th>
    <th>Answer</th>
    <th>Actions</th>
</tr>';


while ($r = $rows->fetch_assoc()) {

    echo '<tr>

    <td>' . e($r['question']) . '</td>

    <td>' . e($r['answer']) . '</td>

    <td>

    <a class="btn" href="?edit=' . (int)$r['id'] . '">Edit</a>

    <form method="post"
          style="display:inline"
          onsubmit="return confirm(\'Delete this FAQ?\')">

        <input type="hidden" name="csrf"
               value="' . e(csrf_token()) . '">

        <input type="hidden" name="action" value="delete">

        <input type="hidden" name="id"
               value="' . (int)$r['id'] . '">

        <button type="submit" class="danger">Delete</button>

    </form>

    </td>

    </tr>';
}

echo '</table></section>';

admin_footer();