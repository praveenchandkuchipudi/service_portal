<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_slug = $_POST['service'];
    $worker_id = $_POST['worker_id'];
    $customer_name = $_POST['customer_name'];
    $customer_phone = $_POST['customer_phone'];
    $customer_address = $_POST['customer_address'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    $special_requirements = $_POST['special_requirements'] ?? '';

    try {
        // Get service ID from slug
        $stmt = $pdo->prepare("SELECT id FROM services WHERE slug = ?");
        $stmt->execute([$service_slug]);
        $service = $stmt->fetch();
        
        if (!$service) {
            throw new Exception("Service not found");
        }

        // Insert booking
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, worker_id, service_id, customer_name, customer_phone, customer_address, booking_date, booking_time, special_requirements) VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $worker_id,
            $service['id'],
            $customer_name,
            $customer_phone,
            $customer_address,
            $booking_date,
            $booking_time,
            $special_requirements
        ]);

        echo json_encode(['success' => true, 'message' => 'Booking confirmed successfully!']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Booking failed: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>