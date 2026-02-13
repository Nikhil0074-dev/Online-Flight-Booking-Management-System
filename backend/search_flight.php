<?php
// Flight search processing script
require_once 'config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$origin = sanitize($_POST['origin'] ?? '');
$destination = sanitize($_POST['destination'] ?? '');
$departure_date = $_POST['departure_date'] ?? '';
$passengers = (int)($_POST['passengers'] ?? 1);

if (empty($origin) || empty($destination) || empty($departure_date)) {
    echo json_encode(['success' => false, 'message' => 'Origin, destination, and departure date are required']);
    exit();
}

if ($origin === $destination) {
    echo json_encode(['success' => false, 'message' => 'Origin and destination cannot be the same']);
    exit();
}

try {
    // Search for flights
    $query = "SELECT f.flight_id, f.flight_number, f.origin, f.destination, f.departure_time, f.arrival_time, f.price, f.seats_available,
                     a.name as airline_name
              FROM flights f
              JOIN airlines a ON f.airline_id = a.airline_id
              WHERE f.origin = :origin
              AND f.destination = :destination
              AND DATE(f.departure_time) = :departure_date
              AND f.status = 'active'
              AND f.seats_available >= :passengers
              ORDER BY f.departure_time ASC";

    $stmt = $db->prepare($query);
    $stmt->bindParam(':origin', $origin);
    $stmt->bindParam(':destination', $destination);
    $stmt->bindParam(':departure_date', $departure_date);
    $stmt->bindParam(':passengers', $passengers);
    $stmt->execute();

    $flights = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($flights) > 0) {
        echo json_encode([
            'success' => true,
            'flights' => $flights
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No flights found for the selected criteria']);
    }

} catch (PDOException $e) {
    error_log("Flight search error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>
