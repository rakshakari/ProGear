<?php
require_once __DIR__ . '/_admin.php';

$search = trim($_GET['search'] ?? '');
$statusFilter = $_GET['status'] ?? '';

$allowedStatuses = ['New', 'Read', 'Replied'];

// Update message status
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $messageId = (int)($_POST['message_id'] ?? 0);
    $newStatus = $_POST['status'] ?? '';

    if ($messageId > 0 && in_array($newStatus, $allowedStatuses, true)) {
        $stmt = $conn->prepare(
            "UPDATE contact_messages SET status = ? WHERE id = ?"
        );
        $stmt->bind_param('si', $newStatus, $messageId);
        $stmt->execute();

        $_SESSION['flash'] = $stmt->affected_rows >= 0
            ? 'Message status updated successfully.'
            : 'Unable to update message.';
    } else {
        $_SESSION['flash'] = 'Invalid message details.';
    }

    header('Location: contact-messages.php');
    exit;
}

// Get contact messages
$sql = "SELECT * FROM contact_messages WHERE 1=1";
$params = [];
$types = '';

if ($search !== '') {
    $sql .= " AND (full_name LIKE ? OR email LIKE ? OR subject LIKE ?)";
    $term = "%{$search}%";
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
    $types .= 'sss';
}

if (in_array($statusFilter, $allowedStatuses, true)) {
    $sql .= " AND status = ?";
    $params[] = $statusFilter;
    $types .= 's';
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);

if ($params) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$messages = $stmt->get_result();

admin_header('Customer Contact Messages');
flash_message();
?>

<div class="card">
    <h2>Customer Enquiries</h2>

    <form method="GET" style="margin-bottom: 20px; display:flex; gap:10px; flex-wrap:wrap;">

        <input
            type="text"
            name="search"
            placeholder="Search name, email or subject"
            value="<?= e($search) ?>"
        >

        <select name="status">
            <option value="">All Statuses</option>

            <?php foreach ($allowedStatuses as $status): ?>
                <option value="<?= e($status) ?>"
                    <?= $statusFilter === $status ? 'selected' : '' ?>>
                    <?= e($status) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Search</button>

        <a href="contact-messages.php">Clear</a>

    </form>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($messages->num_rows > 0): ?>

                    <?php while ($message = $messages->fetch_assoc()): ?>
                        <tr>
                            <td><?= (int)$message['id'] ?></td>

                            <td><?= e($message['full_name']) ?></td>

                            <td><?= e($message['email']) ?></td>

                            <td><?= e($message['subject']) ?></td>

                            <td style="min-width:250px; white-space:normal;">
                                <?= nl2br(e($message['message'])) ?>
                            </td>

                            <td><?= e($message['created_at']) ?></td>

                            <td><?= e($message['status']) ?></td>

                            <td>
                                <form method="POST" action="contact-messages.php">
                                    <input type="hidden" name="csrf"
                                           value="<?= e(csrf_token()) ?>">

                                    <input type="hidden" name="message_id"
                                           value="<?= (int)$message['id'] ?>">

                                    <select name="status">
                                        <?php foreach ($allowedStatuses as $status): ?>
                                            <option value="<?= e($status) ?>"
                                                <?= $message['status'] === $status ? 'selected' : '' ?>>
                                                <?= e($status) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <button type="submit">Save</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8">No contact messages found.</td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php admin_footer(); ?>