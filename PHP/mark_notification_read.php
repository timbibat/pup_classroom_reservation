<?php
require_once 'auth.php';
requireLogin(); // Ensure the user is logged in

// Include database connection
require_once 'config.php'; // Assuming $pdo is available

header('Content-Type: application/json'); // Indicate that the response is JSON

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $notificationId = $_POST['notification_id'] ?? null;
    $userId = $_SESSION['user_id'];

    if ($notificationId) {
        try {
            $updateReadStmt = $pdo->prepare("UPDATE notifications SET is_read = TRUE WHERE id = ? AND user_id = ?");
            $updateReadStmt->execute([$notificationId, $userId]);

            if ($updateReadStmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Notification marked as read.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Notification not found or already read.']);
            }
        } catch (PDOException $e) {
            error_log("Database error marking notification read: " . $e->getMessage());
            http_response_code(500); // Internal Server Error
            echo json_encode(['success' => false, 'message' => 'Database error.']);
        }
    } else {
        http_response_code(400); // Bad Request
        echo json_encode(['success' => false, 'message' => 'Notification ID is missing.']);
    }
} else {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>