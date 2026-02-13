<?php
// Get flight details script
require_once 'config/db.php';

header('Content-Type: application/json');

$flight_id = (int)($_GET['flight_id'] ?? 0);

if ($flight_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid flight ID']);
    exit();
}

try {
    $query = "SELECT f.*, a.name as airline_name
              FROM flights f
              JOIN airlines a ON f.airline_id = a.airline_id
              WHERE f.flight_id = :flight_id AND f.status = 'active'";

    $stmt = $db->prepare($query);
    $stmt->bindParam(':flight_id', $flight_id);
    $stmt->execute();

    if ($stmt->rowCount() === 1) {
        $flight = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode([
            'success' => true,
            'flight' => $flight
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Flight not found']);
    }

} catch (PDOException $e) {
    error_log("Get flight details error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>
