<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
if (!isset($_GET['booking_id'])) {
    header('Location: my_bookings.php');
    exit();
}
include_once 'includes/db.php';
include_once 'includes/functions.php';
include_once 'templates/header.php';

$booking_id = $_GET['booking_id'];
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ?");
$stmt->execute([$booking_id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

$bus = get_all('buses where id = ' . $booking['bus_id'])[0];
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h2 class="text-center">Booking Confirmation</h2>
                </div>
                <div class="card-body text-center">
                    <p>Your booking has been confirmed!</p>
                    <hr>
                    <h3>Ticket Details</h3>
                    <p><strong>Booking ID:</strong> <?php echo $booking['id']; ?></p>
                    <p><strong>Bus:</strong> <?php echo get_bus_name($booking['bus_id']); ?></p>
                    <p><strong>From:</strong> <?php echo get_city_name($bus['from_city_id']); ?></p>
                    <p><strong>To:</strong> <?php echo get_city_name($bus['to_city_id']); ?></p>
                    <p><strong>Seats:</strong> <?php echo $booking['seats']; ?></p>
                    <p><strong>Total Price:</strong> ₹<?php echo $booking['total_price']; ?></p>
                    <a href="my_bookings.php" class="btn btn-primary mt-3">View My Bookings</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once 'templates/footer.php'; ?>