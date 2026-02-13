<?php
// Payment processing script (simulated)
require_once 'config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// For demo purposes, we'll simulate payment processing
$booking_id = (int)($_POST['booking_id'] ?? 0);
$card_number = sanitize($_POST['card_number'] ?? '');
$expiry_date = sanitize($_POST['expiry_date'] ?? '');
$cvv = sanitize($_POST['cvv'] ?? '');
$card_holder = sanitize($_POST['card_holder'] ?? '');

if ($booking_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid booking ID']);
    exit();
}

if (empty($card_number) || empty($expiry_date) || empty($cvv) || empty($card_holder)) {
    echo json_encode(['success' => false, 'message' => 'All payment fields are required']);
    exit();
}

// Basic validation
if (strlen(preg_replace('/\s+/', '', $card_number)) < 13 || strlen(preg_replace('/\s+/', '', $card_number)) > 19) {
    echo json_encode(['success' => false, 'message' => 'Invalid card number']);
    exit();
}

if (!preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $expiry_date)) {
    echo json_encode(['success' => false, 'message' => 'Invalid expiry date format (MM/YY)']);
    exit();
}

if (!preg_match('/^\d{3,4}$/', $cvv)) {
    echo json_encode(['success' => false, 'message' => 'Invalid CVV']);
    exit();
}

try {
    // Check if booking exists and payment is pending
    $query = "SELECT b.booking_id, b.total_amount, p.status as payment_status
              FROM bookings b
              LEFT JOIN payments p ON b.booking_id = p.booking_id
              WHERE b.booking_id = :booking_id";

    $stmt = $db->prepare($query);
    $stmt->bindParam(':booking_id', $booking_id);
    $stmt->execute();

    if ($stmt->rowCount() === 0) {
        echo json_encode(['success' => false, 'message' => 'Booking not found']);
        exit();
    }

    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (($booking['payment_status'] ?? null) === 'completed') {
        echo json_encode(['success' => false, 'message' => 'Payment already completed']);
        exit();
    }

    // Simulate payment processing delay
    sleep(2);

    // Simulate payment success (90% success rate for demo)
    $payment_success = (rand(1, 10) <= 9);

    if ($payment_success) {
        // Start transaction
        $db->beginTransaction();

        // Update or create payment record
        if ($booking['payment_status'] === null) {
            $query = "INSERT INTO payments (booking_id, amount, payment_method, status, transaction_id)
                      VALUES (:booking_id, :amount, 'credit_card', 'completed', :transaction_id)";
        } else {
            $query = "UPDATE payments SET status = 'completed', payment_date = CURRENT_TIMESTAMP,
                      transaction_id = :transaction_id WHERE booking_id = :booking_id";
        }

        $stmt = $db->prepare($query);
        $stmt->bindParam(':booking_id', $booking_id);
        $stmt->bindParam(':amount', $booking['total_amount']);
        $stmt->bindParam(':transaction_id', 'TXN_' . time() . '_' . rand(1000, 9999));

        if (!$stmt->execute()) {
            $db->rollBack();
            echo json_encode(['success' => false, 'message' => 'Payment processing failed']);
            exit();
        }

        // Update booking status
        $query = "UPDATE bookings SET status = 'confirmed' WHERE booking_id = :booking_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':booking_id', $booking_id);

        if (!$stmt->execute()) {
            $db->rollBack();
            echo json_encode(['success' => false, 'message' => 'Failed to update booking status']);
            exit();
        }

        $db->commit();

        echo json_encode([
            'success' => true,
            'message' => 'Payment processed successfully!',
            'transaction_id' => 'TXN_' . time() . '_' . rand(1000, 9999)
        ]);
    } else {
        // Payment failed - could be due to insufficient funds, card declined, etc.
        echo json_encode(['success' => false, 'message' => 'Payment failed. Please check your card details and try again.']);
    }

} catch (PDOException $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    error_log("Payment processing error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>
