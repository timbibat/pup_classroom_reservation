<?php
require_once 'auth.php';
requireLogin();
require_once 'config.php';

if ($_POST) {
    $classroom_id = $_POST['classroom_id'];
    $time_slot_id = $_POST['time_slot_id'];
    $reservation_date = $_POST['reservation_date'];
    $user_id = $_SESSION['user_id'];
    $reserved_by = $_SESSION['full_name'];
    $contact_info = $_POST['contact_info'];
    $purpose = $_POST['purpose'];
    $course = $_POST['course'];
    $year = $_POST['year'];
    $section = $_POST['section'];

    try {
        // Check for existing pending reservation
        $userCheckSql = "SELECT id FROM reservations 
                        WHERE classroom_id = ? AND time_slot_id = ? AND user_id = ? AND status = 'pending'";
        $userCheckStmt = $pdo->prepare($userCheckSql);
        $userCheckStmt->execute([$classroom_id, $time_slot_id, $user_id]);
        if ($userCheckStmt->rowCount() > 0) {
            $_SESSION['reservation_error'] = "You already have a pending reservation for this time slot!";
            header('Location: index.php');
            exit;
        }

        // Insert into reservations (now includes reservation_date and reserved_by)
        $sql = "INSERT INTO reservations (classroom_id, time_slot_id, reservation_date, user_id, reserved_by, status)
                VALUES (?, ?, ?, ?, ?, 'pending')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$classroom_id, $time_slot_id, $reservation_date, $user_id, $reserved_by]);
        $reservation_id = $pdo->lastInsertId();

        // Insert into reservation_details (without reservation_date and reserved_by)
        $sqlDetails = "INSERT INTO reservation_details (reservation_id, contact_info, purpose, course, year, section)
                       VALUES (?, ?, ?, ?, ?, ?)";
        $stmtDetails = $pdo->prepare($sqlDetails);
        $stmtDetails->execute([$reservation_id, $contact_info, $purpose, $course, $year, $section]);

        $_SESSION['reservation_success'] = "Your reservation request has been submitted for approval!";
    } catch (PDOException $e) {
        $_SESSION['reservation_error'] = "Error submitting reservation: " . $e->getMessage();
    }
    header('Location: index.php');
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>
