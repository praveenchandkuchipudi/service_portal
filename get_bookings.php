<?php
require_once 'config.php';

try {
    $stmt = $pdo->query("
        SELECT 
            b.id,
            b.customer_name,
            b.customer_phone,
            b.customer_address,
            b.booking_date,
            b.booking_time,
            b.special_requirements,
            b.status,
            b.created_at,
            s.name as service_name,
            w.name as worker_name
        FROM bookings b
        JOIN services s ON b.service_id = s.id
        JOIN workers w ON b.worker_id = w.id
        ORDER BY b.created_at DESC
    ");
    
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($bookings);
} catch (Exception $e) {
    echo json_encode([]);
}
?>