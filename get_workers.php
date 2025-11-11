<?php
require_once 'config.php';

$service_slug = $_GET['service'] ?? '';

try {
    $stmt = $pdo->prepare("
        SELECT w.id, w.name, w.phone, w.location, w.experience, w.rating 
        FROM workers w 
        JOIN services s ON w.service_id = s.id 
        WHERE s.slug = ?
    ");
    $stmt->execute([$service_slug]);
    $workers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($workers);
} catch (Exception $e) {
    echo json_encode([]);
}
?>