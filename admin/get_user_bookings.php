<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('HTTP/1.1 401 Unauthorized');
    exit();
}

include_once '../includes/db.php';
include_once '../includes/functions.php';

if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];
    $bookings = get_user_bookings($user_id);
    
    $response = [];
    foreach ($bookings as $booking) {
        $stmt = $pdo->prepare("SELECT * FROM buses WHERE id = ?");
        $stmt->execute([$booking['bus_id']]);
        $bus = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($bus) {
            $response[] = [
                'id' => $booking['id'],
                'bus_name' => $bus['name'],
                'from_city' => get_city_name($bus['from_city_id']),
                'to_city' => get_city_name($bus['to_city_id']),
                'seats' => $booking['seats'],
                'total_price' => $booking['total_price'],
                'status' => $booking['status']
            ];
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
}