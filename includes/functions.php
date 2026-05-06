-<?php
include_once 'db.php';

// General Functions
function get_all($table) {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM $table");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function count_total($table) {
    global $pdo;
    $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
    return $stmt->fetchColumn();
}

// User Functions
function register_user($name, $email, $password) {
    global $pdo;
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    return $stmt->execute([$name, $email, $hashed_password]);
}

function login_user($email, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

function get_user_name($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT name FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetchColumn();
}

function get_user_bookings($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// Bus Functions
function add_bus($name, $from_city, $to_city, $departure_time, $arrival_time, $price, $seats) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO buses (name, from_city_id, to_city_id, departure_time, arrival_time, price, seats) VALUES (?, ?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$name, $from_city, $to_city, $departure_time, $arrival_time, $price, $seats]);
}

function update_bus($id, $name, $from_city, $to_city, $departure_time, $arrival_time, $price, $seats) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE buses SET name = ?, from_city_id = ?, to_city_id = ?, departure_time = ?, arrival_time = ?, price = ?, seats = ? WHERE id = ?");
    return $stmt->execute([$name, $from_city, $to_city, $departure_time, $arrival_time, $price, $seats, $id]);
}

function delete_bus($id) {
    global $pdo;
    try {
        $id = (int)$id;
        // Check if bus has bookings
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE bus_id = ?");
        $stmt->execute([$id]);
        if ($stmt->fetchColumn() > 0) {
            return false; // Cannot delete if has bookings
        }
        $stmt = $pdo->prepare("DELETE FROM buses WHERE id = ?");
        return $stmt->execute([$id]);
    } catch (Exception $e) {
        return false;
    }
}

function get_bus_name($bus_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT name FROM buses WHERE id = ?");
    $stmt->execute([$bus_id]);
    return $stmt->fetchColumn();
}

// City Functions
function add_city($name) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO cities (name) VALUES (?)");
    return $stmt->execute([$name]);
}

function update_city($id, $name) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE cities SET name = ? WHERE id = ?");
    return $stmt->execute([$name, $id]);
}

function delete_city($id) {
    global $pdo;
    try {
        $id = (int)$id;
        // Check if city is used in buses
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM buses WHERE from_city_id = ? OR to_city_id = ?");
        $stmt->execute([$id, $id]);
        if ($stmt->fetchColumn() > 0) {
            return false; // Cannot delete if used in buses
        }
        $stmt = $pdo->prepare("DELETE FROM cities WHERE id = ?");
        return $stmt->execute([$id]);
    } catch (Exception $e) {
        return false;
    }
}

function get_city_name($city_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT name FROM cities WHERE id = ?");
    $stmt->execute([$city_id]);
    return $stmt->fetchColumn();
}

// Booking Functions
function create_booking($user_id, $bus_id, $seats, $total_price) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO bookings (user_id, bus_id, seats, total_price) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$user_id, $bus_id, $seats, $total_price]);
}

function cancel_booking($booking_id) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
    return $stmt->execute([$booking_id]);
}

function delete_booking($booking_id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
    return $stmt->execute([$booking_id]);
}

function get_booked_seats_count($bus_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT seats FROM bookings WHERE bus_id = ? AND status = 'confirmed'");
    $stmt->execute([$bus_id]);
    $booked_seats_string = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $booked_seats = 0;
    foreach ($booked_seats_string as $seats) {
        $booked_seats += count(explode(',', $seats));
    }
    return $booked_seats;
}

// Admin Functions
function delete_user($user_id) {
    global $pdo;
    // First, delete the user's bookings
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE user_id = ?");
    $stmt->execute([$user_id]);
    // Then, delete the user
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    return $stmt->execute([$user_id]);
}
?>