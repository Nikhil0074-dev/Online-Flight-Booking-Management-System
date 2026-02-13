<?php
// Flight booking processing script
require_once 'config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// For demo purposes, we'll simulate a logged-in user
// In a real application, you'd check session authentication
$user_id = 1; // Demo user ID

$flight_id = (int)($_POST['flight_id'] ?? 0);
$passenger_name = sanitize($_POST['passenger_name'] ?? '');
$passenger_email = sanitize($_POST['passenger_email'] ?? '');
$passenger_phone = sanitize($_POST['passenger_phone'] ?? '');
$seats_booked = (int)($_POST['seats'] ?? 1);

if ($flight_id <= 0 || empty($passenger_name) || empty($passenger_email) || empty($passenger_phone)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit();
}

if (!filter_var($passenger_email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit();
}

if ($seats_booked < 1 || $seats_booked > 4) {
    echo json_encode(['success' => false, 'message' => 'Invalid number of seats']);
    exit();
}

try {
    // Start transaction
    $db->beginTransaction();

    // Get flight details and check availability
    $query = "SELECT price, seats_available FROM flights WHERE flight_id = :flight_id AND status = 'active' FOR UPDATE";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':flight_id', $flight_id);
    $stmt->execute();

    if ($stmt->rowCount() === 0) {
        $db->rollBack();
        echo json_encode(['success' => false, 'message' => 'Flight not found or not available']);
        exit();
    }

    $flight = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($flight['seats_available'] < $seats_booked) {
        $db->rollBack();
        echo json_encode(['success' => false, 'message' => 'Not enough seats available']);
        exit();
    }

    $total_amount = $flight['price'] * $seats_booked;

    // Create booking
    $query = "INSERT INTO bookings (user_id, flight_id, seats_booked, total_amount, passenger_name, passenger_email, passenger_phone)
              VALUES (:user_id, :flight_id, :seats_booked, :total_amount, :passenger_name, :passenger_email, :passenger_phone)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':flight_id', $flight_id);
    $stmt->bindParam(':seats_booked', $seats_booked);
    $stmt->bindParam(':total_amount', $total_amount);
    $stmt->bindParam(':passenger_name', $passenger_name);
    $stmt->bindParam(':passenger_email', $passenger_email);
    $stmt->bindParam(':passenger_phone', $passenger_phone);

    if (!$stmt->execute()) {
        $db->rollBack();
        echo json_encode(['success' => false, 'message' => 'Failed to create booking']);
        exit();
    }

    $booking_id = $db->lastInsertId();

    // Create payment record (simulated as completed for demo)
    $query = "INSERT INTO payments (booking_id, amount, payment_method, status)
              VALUES (:booking_id, :amount, 'credit_card', 'completed')";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':booking_id', $booking_id);
    $stmt->bindParam(':amount', $total_amount);

    if (!$stmt->execute()) {
        $db->rollBack();
        echo json_encode(['success' => false, 'message' => 'Failed to process payment']);
        exit();
    }

    // Update flight seats
    $query = "UPDATE flights SET seats_available = seats_available - :seats_booked WHERE flight_id = :flight_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':seats_booked', $seats_booked);
    $stmt->bindParam(':flight_id', $flight_id);

    if (!$stmt->execute()) {
        $db->rollBack();
        echo json_encode(['success' => false, 'message' => 'Failed to update seat availability']);
        exit();
    }

    // Commit transaction
    $db->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Booking successful!',
        'booking_id' => $booking_id
    ]);

} catch (PDOException $e) {
    $db->rollBack();
    error_log("Booking error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>
