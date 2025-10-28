<?php
require_once 'auth.php';
requireAdmin();
require_once 'config.php';

// Handle user actions (existing code)
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'edit_user':
                $userId = $_POST['user_id'];
                $username = $_POST['username'];
                $email = $_POST['email'];
                $fullName = $_POST['full_name'];
                $userType = $_POST['user_type'];
                $status = $_POST['status'];
                $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, full_name = ?, user_type = ?, status = ? WHERE id = ?");
                if ($stmt->execute([$username, $email, $fullName, $userType, $status, $userId])) {
                    $success = "User updated successfully!";
                } else {
                    $error = "Error updating user.";
                }
                break;

            case 'delete_user':
                $userId = $_POST['user_id'];
                if ($userId == $_SESSION['user_id']) {
                    $error = "You cannot delete your own account.";
                } else {
                    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                    if ($stmt->execute([$userId])) {
                        $success = "User deleted successfully!";
                    } else {
                        $error = "Error deleting user.";
                    }
                }
                break;

            // --- Reservation Actions (Approve/Deny) ---
            case 'update_reservation_status':
                $reservationId = $_POST['reservation_id'];
                $status = $_POST['status']; // 'confirmed' or 'denied'
                $userId = $_POST['user_id'];
                $roomNumber = $_POST['room_number'];
                $slotLabel = $_POST['slot_label'];
                $reservationDate = $_POST['reservation_date'];

                try {
                    if ($status === 'confirmed') {
                        // Get details of the reservation being approved
                        $getReservationSql = "SELECT classroom_id, time_slot_id, reservation_date
                                              FROM reservations
                                              WHERE id = ?";
                        $getReservationStmt = $pdo->prepare($getReservationSql);
                        $getReservationStmt->execute([$reservationId]);
                        $reservationDetails = $getReservationStmt->fetch(PDO::FETCH_ASSOC);

                        $pdo->beginTransaction();

                        // Update the selected reservation to confirmed
                        $stmt = $pdo->prepare("UPDATE reservations SET status = 'confirmed' WHERE id = ?");
                        $stmt->execute([$reservationId]);

                        // Get all other pending reservations for the same slot
                        $getCompetingSql = "SELECT id, user_id
                                            FROM reservations
                                            WHERE classroom_id = ? AND time_slot_id = ? AND reservation_date = ?
                                            AND status = 'pending' AND id != ?";
                        $getCompetingStmt = $pdo->prepare($getCompetingSql);
                        $getCompetingStmt->execute([
                            $reservationDetails['classroom_id'],
                            $reservationDetails['time_slot_id'],
                            $reservationDetails['reservation_date'],
                            $reservationId
                        ]);
                        $competingReservations = $getCompetingStmt->fetchAll(PDO::FETCH_ASSOC);

                        // Auto-cancel all competing pending reservations
                        if (!empty($competingReservations)) {
                            $autoCancelSql = "UPDATE reservations SET status = 'cancelled'
                                            WHERE classroom_id = ? AND time_slot_id = ? AND reservation_date = ?
                                            AND status = 'pending' AND id != ?";
                            $autoCancelStmt = $pdo->prepare($autoCancelSql);
                            $autoCancelStmt->execute([
                                $reservationDetails['classroom_id'],
                                $reservationDetails['time_slot_id'],
                                $reservationDetails['reservation_date'],
                                $reservationId
                            ]);

                            // Send notifications to users whose reservations were auto-cancelled
                            foreach ($competingReservations as $competing) {
                                $autoNotificationMessage = "Your reservation for room " . htmlspecialchars($roomNumber) .
                                    " on " . htmlspecialchars(date('M d, Y', strtotime($reservationDate))) .
                                    " at " . htmlspecialchars($slotLabel) . " has been **CANCELLED** because another reservation was approved for this time slot.";
                                $insertNotificationSql = "INSERT INTO notifications (user_id, reservation_id, message, type) VALUES (?, ?, ?, ?)";
                                $notificationStmt = $pdo->prepare($insertNotificationSql);
                                $notificationStmt->execute([$competing['user_id'], null, $autoNotificationMessage, "danger"]);
                            }
                        }

                        // Send approval notification to the selected user
                        $notificationMessage = "Your reservation for room " . htmlspecialchars($roomNumber) .
                            " on " . htmlspecialchars(date('M d, Y', strtotime($reservationDate))) .
                            " at " . htmlspecialchars($slotLabel) . " has been **APPROVED**.";
                        $notificationType = "success";
                        $insertNotificationSql = "INSERT INTO notifications (user_id, reservation_id, message, type) VALUES (?, ?, ?, ?)";
                        $notificationStmt = $pdo->prepare($insertNotificationSql);
                        $notificationStmt->execute([$userId, $reservationId, $notificationMessage, $notificationType]);

                        $pdo->commit();

                        $competingCount = count($competingReservations);
                        $success = "Reservation confirmed! " . ($competingCount > 0 ? "$competingCount competing reservations were automatically cancelled." : "");

                    } elseif ($status === 'denied') {
                        // Update reservation status to 'cancelled' instead of deleting
                        $stmt = $pdo->prepare("UPDATE reservations SET status = 'cancelled' WHERE id = ?"); // Changed 'denied' to 'cancelled'
                        $stmt->execute([$reservationId]);

                        $notificationMessage = "Your reservation for room " . htmlspecialchars($roomNumber) .
                            " on " . htmlspecialchars(date('M d, Y', strtotime($reservationDate))) .
                            " at " . htmlspecialchars($slotLabel) . " has been **CANCELLED** by the administrator."; // Changed message
                        $notificationType = "danger";
                        $insertNotificationSql = "INSERT INTO notifications (user_id, reservation_id, message, type) VALUES (?, ?, ?, ?)";
                        $notificationStmt = $pdo->prepare($insertNotificationSql);
                        $notificationStmt->execute([$userId, $reservationId, $notificationMessage, $notificationType]);

                        $success = "Reservation cancelled. Notification sent."; // Changed success message
                    }

                } catch (PDOException $e) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    $error = "Database error: " . $e->getMessage();
                }
                break;
        }
    }
}

// Get all reservations with user details (existing code)
$stmt = $pdo->query("
    SELECT r.*, d.contact_info, d.purpose, d.course, d.year, d.section,
           c.room_number, c.room_name, ts.slot_label, u.username, u.email, u.id AS user_reservation_id
    FROM reservations r
    JOIN reservation_details d ON r.id = d.reservation_id
    JOIN classrooms c ON r.classroom_id = c.id
    JOIN time_slots ts ON r.time_slot_id = ts.id
    JOIN users u ON r.user_id = u.id
    ORDER BY r.reservation_date DESC, ts.start_time
");
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all users (existing code)
$userStmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $userStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - ISKEDMO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #810504">
    <div class="container-fluid">
        <img src="../assets/pup-logo-Polytechnic_University_of_the_Philippines.svg" alt="logo" class="logo mx-3" style="width:50px; height:50px;">
        <a class="navbar-brand" href="index.php">ISKEDMO</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav ms-auto">
                <a class="nav-link me-3 text-white" href="index.php">Back to Main</a>
                <a class="nav-link text-white" href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</nav>

    <div class="container-fluid py-4">
        <h1 class="mb-4">Admin Panel</h1>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= htmlspecialchars($success) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <ul class="nav nav-tabs" id="adminTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="reservations-tab" data-bs-toggle="tab" data-bs-target="#reservations" type="button">
                    All Reservations
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button">
                    Manage Users
                </button>
            </li>
        </ul>
        
        <div class="tab-content" id="adminTabsContent">
            <div class="tab-pane fade show active" id="reservations">
                <div class="card mt-3">
                    <div class="card-header">
                        <h5>All Reservations</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Room</th>
                                        <th>Reserved By</th>
                                        <th>Contact</th>
                                        <th>Course</th>
                                        <th>Year</th>
                                        <th>Section</th>
                                        <th>Purpose</th>
                                        <th>Status</th>
                                        <th>Actions</th> </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reservations as $reservation): ?>
                                        <tr>
                                            <td><?= date('M d, Y', strtotime($reservation['reservation_date'])) ?></td>
                                            <td><?= htmlspecialchars($reservation['slot_label']) ?></td>
                                            <td><?= htmlspecialchars($reservation['room_number']) ?></td>
                                            <td><?= htmlspecialchars($reservation['reserved_by']) ?></td>
                                            <td><?= htmlspecialchars($reservation['contact_info']) ?></td>
                                            <td><?= htmlspecialchars($reservation['course']) ?></td>
                                            <td><?= htmlspecialchars($reservation['year']) ?></td>
                                            <td><?= htmlspecialchars($reservation['section']) ?></td>
                                            <td><?= htmlspecialchars($reservation['purpose']) ?></td>
                                            <td>
                                                <span class="badge bg-<?= $reservation['status'] === 'confirmed' ? 'success' : ($reservation['status'] === 'cancelled' ? 'danger' : 'warning') ?>">
                                                    <?= ucfirst($reservation['status']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($reservation['status'] === 'pending'): ?>
                                                    <button class="btn btn-sm btn-success me-1"
                                                            onclick="confirmReservation(<?= $reservation['id'] ?>, <?= $reservation['user_reservation_id'] ?>, '<?= htmlspecialchars($reservation['room_number']) ?>', '<?= htmlspecialchars($reservation['slot_label']) ?>', '<?= htmlspecialchars($reservation['reservation_date']) ?>')">
                                                        Approve
                                                    </button>
                                                    <button class="btn btn-sm btn-danger"
                                                            onclick="denyReservation(<?= $reservation['id'] ?>, <?= $reservation['user_reservation_id'] ?>, '<?= htmlspecialchars($reservation['room_number']) ?>', '<?= htmlspecialchars($reservation['slot_label']) ?>', '<?= htmlspecialchars($reservation['reservation_date']) ?>')">
                                                        Deny
                                                    </button>
                                                <?php elseif ($reservation['status'] === 'confirmed'): ?>
                                                       <button class="btn btn-sm btn-danger"
                                                            onclick="denyReservation(<?= $reservation['id'] ?>, <?= $reservation['user_reservation_id'] ?>, '<?= htmlspecialchars($reservation['room_number']) ?>', '<?= htmlspecialchars($reservation['slot_label']) ?>', '<?= htmlspecialchars($reservation['reservation_date']) ?>')">
                                                            Deny
                                                        </button>
                                                <?php elseif ($reservation['status'] === 'cancelled'): ?>
                                                    <button class="btn btn-sm btn-success me-1"
                                                            onclick="confirmReservation(<?= $reservation['id'] ?>, <?= $reservation['user_reservation_id'] ?>, '<?= htmlspecialchars($reservation['room_number']) ?>', '<?= htmlspecialchars($reservation['slot_label']) ?>', '<?= htmlspecialchars($reservation['reservation_date']) ?>')">
                                                        Approve
                                                    </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="tab-pane fade" id="users">
                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Manage Users</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Username</th>
                                        <th>Full Name</th>
                                        <th>Email</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($user['username']) ?></td>
                                            <td><?= htmlspecialchars($user['full_name']) ?></td>
                                            <td><?= htmlspecialchars($user['email']) ?></td>
                                            <td>
                                                <span class="badge bg-<?= $user['user_type'] === 'admin' ? 'warning' : 'primary' ?>">
                                                    <?= ucfirst($user['user_type']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= $user['status'] === 'active' ? 'success' : 'danger' ?>">
                                                    <?= ucfirst($user['status']) ?>
                                                </span>
                                            </td>
                                            <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary me-1" 
                                                            onclick="editUser(<?= $user['id'] ?>, '<?= htmlspecialchars($user['username']) ?>', '<?= htmlspecialchars($user['email']) ?>', '<?= htmlspecialchars($user['full_name']) ?>', '<?= $user['user_type'] ?>', '<?= $user['status'] ?>')"
                                                            data-bs-toggle="modal" data-bs-target="#editUserModal">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </button>
                                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                    <button class="btn btn-sm btn-outline-danger" 
                                                            onclick="deleteUser(<?= $user['id'] ?>, '<?= htmlspecialchars($user['username']) ?>')"
                                                            data-bs-toggle="modal" data-bs-target="#deleteUserModal">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="edit_user">
                        <input type="hidden" name="user_id" id="editUserId">
                        
                        <div class="mb-3">
                            <label for="editUsername" class="form-label">Username</label>
                            <input type="text" class="form-control" id="editUsername" name="username" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="editEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="editEmail" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="editFullName" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="editFullName" name="full_name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="editUserType" class="form-label">User Type</label>
                            <select class="form-control" id="editUserType" name="user_type" required>
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="editStatus" class="form-label">Status</label>
                            <select class="form-control" id="editStatus" name="status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="delete_user">
                        <input type="hidden" name="user_id" id="deleteUserId">
                        
                        <p>Are you sure you want to delete the user <strong id="deleteUsername"></strong>?</p>
                        <p class="text-danger"><small>This action cannot be undone.</small></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editUser(id, username, email, fullName, userType, status) {
            document.getElementById('editUserId').value = id;
            document.getElementById('editUsername').value = username;
            document.getElementById('editEmail').value = email;
            document.getElementById('editFullName').value = fullName;
            document.getElementById('editUserType').value = userType;
            document.getElementById('editStatus').value = status;
        }

        function deleteUser(id, username) {
            document.getElementById('deleteUserId').value = id;
            document.getElementById('deleteUsername').textContent = username;
        }

        // --- NEW: JavaScript functions for reservation actions ---
        function confirmReservation(reservationId, userId, roomNumber, slotLabel, reservationDate) {
            if (confirm(`Are you sure you want to APPROVE reservation #${reservationId} for ${roomNumber} on ${reservationDate} (${slotLabel})?`)) {
                sendReservationAction(reservationId, userId, 'confirmed', roomNumber, slotLabel, reservationDate);
            }
        }

        function denyReservation(reservationId, userId, roomNumber, slotLabel, reservationDate) {
            if (confirm(`Are you sure you want to DENY reservation #${reservationId} for ${roomNumber} on ${reservationDate} (${slotLabel})?`)) {
                sendReservationAction(reservationId, userId, 'denied', roomNumber, slotLabel, reservationDate);
            }
        }

        function sendReservationAction(reservationId, userId, status, roomNumber, slotLabel, reservationDate) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = ''; // Submit to current page

            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = 'update_reservation_status';
            form.appendChild(actionInput);

            const reservationIdInput = document.createElement('input');
            reservationIdInput.type = 'hidden';
            reservationIdInput.name = 'reservation_id';
            reservationIdInput.value = reservationId;
            form.appendChild(reservationIdInput);

            const userIdInput = document.createElement('input');
            userIdInput.type = 'hidden';
            userIdInput.name = 'user_id';
            userIdInput.value = userId;
            form.appendChild(userIdInput);

            const statusInput = document.createElement('input');
            statusInput.type = 'hidden';
            statusInput.name = 'status';
            statusInput.value = status;
            form.appendChild(statusInput);

            // Pass room details for notification message
            const roomNumberInput = document.createElement('input');
            roomNumberInput.type = 'hidden';
            roomNumberInput.name = 'room_number';
            roomNumberInput.value = roomNumber;
            form.appendChild(roomNumberInput);

            const slotLabelInput = document.createElement('input');
            slotLabelInput.type = 'hidden';
            slotLabelInput.name = 'slot_label';
            slotLabelInput.value = slotLabel;
            form.appendChild(slotLabelInput);

            const reservationDateInput = document.createElement('input');
            reservationDateInput.type = 'hidden';
            reservationDateInput.name = 'reservation_date';
            reservationDateInput.value = reservationDate;
            form.appendChild(reservationDateInput);

            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>