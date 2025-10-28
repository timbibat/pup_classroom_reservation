<?php
require_once 'auth.php';
requireLogin();

header('Content-Type: application/json');

if ($_POST['classroom_id'] && $_POST['date']) {
    $classroom_id = $_POST['classroom_id'];
    $date = $_POST['date'];
   
    $sql = "SELECT ts.id, ts.slot_label, ts.start_time, ts.end_time, 
                   u.full_name as reserved_by,
                   r.status,
                   COUNT(r_pending.id) as pending_count
            FROM time_slots ts
            LEFT JOIN reservations r ON ts.id = r.time_slot_id
                AND r.classroom_id = ?
                AND r.status = 'confirmed'
                AND r.reservation_date = ?
            LEFT JOIN users u ON r.user_id = u.id
            LEFT JOIN reservations r_pending ON ts.id = r_pending.time_slot_id
                AND r_pending.classroom_id = ?
                AND r_pending.status = 'pending'
                AND r_pending.reservation_date = ?
            GROUP BY ts.id, ts.slot_label, ts.start_time, ts.end_time, u.full_name, r.status
            ORDER BY ts.start_time";
   
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$classroom_id, $date, $classroom_id, $date]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
   
    echo json_encode($results);
} else {
    echo json_encode(['error' => 'Missing parameters']);
}
?>
