<?php
// Ticket retrieval script
require_once 'config/db.php';

header('Content-Type: application/json');

$booking_id = (int)($_GET['booking_id'] ?? 0);

if ($booking_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid booking ID']);
    exit();
}

try {
    // Get booking details with flight information
    $query = "SELECT b.*, f.flight_number, f.origin, f.destination, f.departure_time, f.arrival_time,
                     a.name as airline_name
              FROM bookings b
              JOIN flights f ON b.flight_id = f.flight_id
              JOIN airlines a ON f.airline_id = a.airline_id
              WHERE b.booking_id = :booking_id";

    $stmt = $db->prepare($query);
    $stmt->bindParam(':booking_id', $booking_id);
    $stmt->execute();

    if ($stmt->rowCount() === 1) {
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);
        $flight = [
            'flight_number' => $booking['flight_number'],
            'airline_name' => $booking['airline_name'],
            'origin' => $booking['origin'],
            'destination' => $booking['destination'],
            'departure_time' => $booking['departure_time'],
            'arrival_time' => $booking['arrival_time']
        ];

        // Remove flight-specific fields from booking
        unset($booking['flight_number'], $booking['airline_name'], $booking['origin'],
              $booking['destination'], $booking['departure_time'], $booking['arrival_time']);

        echo json_encode([
            'success' => true,
            'booking' => $booking,
            'flight' => $flight
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Booking not found']);
    }

} catch (PDOException $e) {
    error_log("Ticket retrieval error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>
