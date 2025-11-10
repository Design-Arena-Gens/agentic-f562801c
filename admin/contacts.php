<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Handle status update
if (isset($_POST['update_status'])) {
    $id = intval($_POST['contact_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $sql = "UPDATE contacts SET status = '$status' WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        $success_message = "Contact status updated successfully!";
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM contacts WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        $success_message = "Message deleted successfully!";
    }
}

// Get all contacts
$sql = "SELECT * FROM contacts ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
$contacts = array();
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $contacts[] = $row;
    }
}

// Get contact details if viewing
$contact_details = null;
if (isset($_GET['view'])) {
    $id = intval($_GET['view']);
    $sql = "SELECT * FROM contacts WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows($result) == 1) {
        $contact_details = mysqli_fetch_assoc($result);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Messages - AIPS Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'includes/sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="admin-header py-3 mb-4">
                    <h2>Contact Messages</h2>
                </div>

                <?php if (isset($success_message)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $success_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Message</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($contacts) > 0): ?>
                                        <?php foreach ($contacts as $contact): ?>
                                            <tr class="<?php echo $contact['status'] == 'new' ? 'table-light' : ''; ?>">
                                                <td><?php echo $contact['id']; ?></td>
                                                <td><?php echo htmlspecialchars($contact['name']); ?></td>
                                                <td><?php echo htmlspecialchars($contact['email']); ?></td>
                                                <td><?php echo htmlspecialchars(substr($contact['message'], 0, 50)); ?>...</td>
                                                <td>
                                                    <span class="badge bg-<?php echo $contact['status'] == 'new' ? 'primary' : 'secondary'; ?>">
                                                        <?php echo ucfirst($contact['status']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('M d, Y', strtotime($contact['created_at'])); ?></td>
                                                <td>
                                                    <a href="contacts.php?view=<?php echo $contact['id']; ?>" class="btn btn-sm btn-primary">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="contacts.php?delete=<?php echo $contact['id']; ?>"
                                                       class="btn btn-sm btn-danger"
                                                       onclick="return confirm('Delete this message?')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">No messages yet</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Contact Details Modal -->
    <?php if ($contact_details): ?>
    <div class="modal fade show" id="contactModal" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Message Details</h5>
                    <a href="contacts.php" class="btn-close"></a>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <strong>From:</strong> <?php echo htmlspecialchars($contact_details['name']); ?><br>
                        <strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($contact_details['email']); ?>"><?php echo htmlspecialchars($contact_details['email']); ?></a><br>
                        <strong>Date:</strong> <?php echo date('M d, Y H:i', strtotime($contact_details['created_at'])); ?>
                    </div>

                    <div class="mb-3">
                        <strong>Message:</strong>
                        <div class="p-3 bg-light rounded mt-2">
                            <?php echo nl2br(htmlspecialchars($contact_details['message'])); ?>
                        </div>
                    </div>

                    <hr>
                    <form method="POST" action="contacts.php">
                        <input type="hidden" name="contact_id" value="<?php echo $contact_details['id']; ?>">
                        <div class="mb-3">
                            <label for="status" class="form-label">Update Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="new" <?php echo $contact_details['status'] == 'new' ? 'selected' : ''; ?>>New</option>
                                <option value="read" <?php echo $contact_details['status'] == 'read' ? 'selected' : ''; ?>>Read</option>
                                <option value="replied" <?php echo $contact_details['status'] == 'replied' ? 'selected' : ''; ?>>Replied</option>
                                <option value="archived" <?php echo $contact_details['status'] == 'archived' ? 'selected' : ''; ?>>Archived</option>
                            </select>
                        </div>
                        <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                        <a href="mailto:<?php echo htmlspecialchars($contact_details['email']); ?>" class="btn btn-success">
                            <i class="bi bi-envelope"></i> Reply via Email
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
