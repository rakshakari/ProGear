<?php
require_once __DIR__ . '/_admin.php';

// Handle add, edit and delete actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    csrf_check();

    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    // DELETE CUSTOMER
    if ($action === 'delete') {

        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param('i', $id);
            $stmt->execute();

            $_SESSION['flash'] = 'Customer deleted successfully.';
        }

    }

    // ADD OR EDIT CUSTOMER
    elseif ($action === 'save') {

        $name = trim($_POST['name'] ?? '');

        $email = filter_var(
            trim($_POST['email'] ?? ''),
            FILTER_VALIDATE_EMAIL
        );

        $password = $_POST['password'] ?? '';

        if ($name === '' || !$email) {

            $_SESSION['flash'] = 'Please enter a valid name and email.';

        }

        // EDIT CUSTOMER
        elseif ($id > 0) {

            $stmt = $conn->prepare(
                "UPDATE users SET name = ?, email = ? WHERE id = ?"
            );

            $stmt->bind_param('ssi', $name, $email, $id);

            try {
                $stmt->execute();
                $_SESSION['flash'] = 'Customer updated successfully.';

            } catch (mysqli_sql_exception $e) {

                if ($e->getCode() == 1062) {
                    $_SESSION['flash'] =
                        'This email address is already registered.';
                } else {
                    throw $e;
                }
            }

        }

        // ADD CUSTOMER
        elseif (strlen($password) < 8) {

            $_SESSION['flash'] =
                'Password must contain at least 8 characters.';

        }

        else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                'sss',
                $name,
                $email,
                $hashedPassword
            );

            try {
                $stmt->execute();
                $_SESSION['flash'] = 'Customer added successfully.';

            } catch (mysqli_sql_exception $e) {

                if ($e->getCode() == 1062) {
                    $_SESSION['flash'] =
                        'This email address is already registered.';
                } else {
                    throw $e;
                }
            }

        }

    }

    header('Location: users.php');
    exit;
}


// LOAD CUSTOMER FOR EDITING
$edit = null;

if (isset($_GET['edit'])) {

    $id = (int)$_GET['edit'];

    $stmt = $conn->prepare(
        "SELECT id, name, email FROM users WHERE id = ?"
    );

    $stmt->bind_param('i', $id);
    $stmt->execute();

    $edit = $stmt->get_result()->fetch_assoc();

}


// SEARCH CUSTOMERS
$q = trim($_GET['q'] ?? '');

$like = '%' . $q . '%';

$stmt = $conn->prepare(
    "SELECT id, name, email
     FROM users
     WHERE name LIKE ? OR email LIKE ?
     ORDER BY id DESC"
);

$stmt->bind_param('ss', $like, $like);
$stmt->execute();

$rows = $stmt->get_result();


// DISPLAY PAGE
admin_header('User Management');

flash_message();


// ADD / EDIT FORM
echo '<section class="panel">';

echo '<h2>' . ($edit ? 'Edit Customer' : 'Add Customer') . '</h2>';

echo '<form method="post">';

echo '<input type="hidden" name="csrf" value="' .
     e(csrf_token()) . '">';

echo '<input type="hidden" name="action" value="save">';

echo '<input type="hidden" name="id" value="' .
     e($edit['id'] ?? 0) . '">';

echo '<label>Customer Name</label>';

echo '<input type="text" name="name" required value="' .
     e($edit['name'] ?? '') . '">';

echo '<label>Email Address</label>';

echo '<input type="email" name="email" required value="' .
     e($edit['email'] ?? '') . '">';

if (!$edit) {

    echo '<label>Password</label>';

    echo '<input type="password" name="password" minlength="8" required>';

}

echo '<button type="submit">';

echo $edit ? 'Update Customer' : 'Add Customer';

echo '</button>';

echo '</form>';

echo '</section>';


// CUSTOMER SEARCH AND TABLE
echo '<section class="panel">';

echo '<h2>Registered Customers</h2>';

echo '<form method="get" class="inline">';

echo '<input name="q" placeholder="Search by name or email" value="' .
     e($q) . '">';

echo '<button type="submit">Search</button>';

echo '</form>';

echo '<table>';

echo '<tr>
        <th>Name</th>
        <th>Email</th>
        <th>Actions</th>
      </tr>';

while ($r = $rows->fetch_assoc()) {

    echo '<tr>';

    echo '<td>' . e($r['name']) . '</td>';

    echo '<td>' . e($r['email']) . '</td>';

    echo '<td>';

    echo '<a class="btn" href="?edit=' .
         (int)$r['id'] . '">Edit</a>';

    echo '<form method="post"
          style="display:inline"
          onsubmit="return confirm(\'Are you sure you want to delete this customer?\')">';

    echo '<input type="hidden" name="csrf" value="' .
         e(csrf_token()) . '">';

    echo '<input type="hidden" name="action" value="delete">';

    echo '<input type="hidden" name="id" value="' .
         (int)$r['id'] . '">';

    echo '<button type="submit" class="danger">Delete</button>';

    echo '</form>';

    echo '</td>';

    echo '</tr>';
}

echo '</table>';

echo '</section>';

admin_footer();