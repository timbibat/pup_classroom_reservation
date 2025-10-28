<?php
require_once 'auth.php';
requireLogin(); // Ensure the user is logged in

// Include database connection
require_once 'config.php'; // Assuming $pdo is available

header('Content-Type: application/json'); // Indicate that the response is JSON

$searchTerm = $_GET['search'] ?? ''; // Get the search term from the AJAX request

$sql = "SELECT c.*, d.description, d.capacity, d.building, d.floor, d.equipment, d.image_url
        FROM classrooms c
        JOIN classroom_details d ON c.id = d.classroom_id
        WHERE c.status = 'available'";
$params = [];

if (!empty($searchTerm)) {
    // Add search conditions to the SQL query
    // Search across room_number, room_name, description, building, equipment
    $sql .= " AND (c.room_number LIKE ? OR c.room_name LIKE ? OR d.description LIKE ? OR d.building LIKE ? OR d.equipment LIKE ?)";
    $searchWildcard = '%' . $searchTerm . '%';
    // Bind the wildcard to each placeholder
    $params = [$searchWildcard, $searchWildcard, $searchWildcard, $searchWildcard, $searchWildcard];
}

$sql .= " ORDER BY c.room_number";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $classrooms = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($classrooms); // Output the classrooms as JSON
} catch (PDOException $e) {
    // Log the error (for debugging, not to be shown to users)
    error_log("Database error in search_classrooms.php: " . $e->getMessage());
    http_response_code(500); // Internal Server Error
    echo json_encode(['error' => 'An error occurred while fetching classrooms.']);
}
?>