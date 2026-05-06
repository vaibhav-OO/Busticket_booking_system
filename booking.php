<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
if (!isset($_GET['bus_id'])) {
    header('Location: search.php');
    exit();
}
include_once 'includes/db.php';
include_once 'includes/functions.php';
include_once 'templates/header.php';

$bus_id = $_GET['bus_id'];
$stmt = $pdo->prepare("SELECT * FROM buses WHERE id = ?");
$stmt->execute([$bus_id]);
$bus = $stmt->fetch(PDO::FETCH_ASSOC);

// Get already booked seats
$stmt = $pdo->prepare("SELECT GROUP_CONCAT(seats) as all_seats FROM bookings WHERE bus_id = ? AND status = 'confirmed'");
$stmt->execute([$bus_id]);
$booked_seats_string = $stmt->fetchColumn();
$booked_seats = $booked_seats_string ? explode(',', $booked_seats_string) : [];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_booking'])) {
    $seats = $_POST['seats'];
    $total_price = count(explode(',', $seats)) * $bus['price'];
    $user_id = $_SESSION['user']['id'];
    
    if (create_booking($user_id, $bus_id, $seats, $total_price)) {
        // Show success popup and redirect
        echo "<script>
            Swal.fire({
                title: 'Booking Confirmed!',
                text: 'Your ticket has been successfully booked.',
                icon: 'success',
                confirmButtonText: 'View Ticket'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'view_booking.php?booking_id=" . $pdo->lastInsertId() . "';
                }
            });
        </script>";
    } else {
        // Show error popup
        echo "<script>
            Swal.fire({
                title: 'Error!',
                text: 'Failed to book ticket.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        </script>";
    }
}
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h2 class="mb-4">Select Your Seats</h2>
                    <div class="bus-layout">
                        <div class="driver-seat"><i class="fas fa-steering-wheel"></i></div>
                        <?php 
                        $seat_number = 1;
                        for ($i = 1; $i <= 6; $i++) { // 6 rows
                            echo '<div class="seat-row">';
                            // Left side (2 seats)
                            echo '<div class="seat-group">';
                            for ($j = 1; $j <= 2; $j++) {
                                $is_booked = in_array($seat_number, $booked_seats);
                                echo '<div class="seat ' . ($is_booked ? 'booked' : '') . '" data-seat-number="' . $seat_number . '">' . $seat_number . '</div>';
                                $seat_number++;
                            }
                            echo '</div>';

                            // Aisle
                            echo '<div class="aisle"></div>';

                            // Right side (1 seat)
                            echo '<div class="seat-group">';
                            for ($j = 1; $j <= 1; $j++) {
                                 if ($seat_number <= 18) { // 18 seats total
                                    $is_booked = in_array($seat_number, $booked_seats);
                                    echo '<div class="seat ' . ($is_booked ? 'booked' : '') . '" data-seat-number="' . $seat_number . '">' . $seat_number . '</div>';
                                    $seat_number++;
                                 }
                            }
                            echo '</div>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                     <div class="seat-map-legend mt-4">
                        <div class="legend-item">
                            <div class="seat legend-seat"></div> Available
                        </div>
                        <div class="legend-item">
                            <div class="seat legend-seat selected"></div> Selected
                        </div>
                        <div class="legend-item">
                            <div class="seat legend-seat booked"></div> Booked
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h2>Booking Summary</h2>
                    <hr>
                    <p><strong>Bus:</strong> <?php echo $bus['name']; ?></p>
                    <p><strong>Route:</strong> <?php echo get_city_name($bus['from_city_id']); ?> to <?php echo get_city_name($bus['to_city_id']); ?></p>
                    <p><strong>Price per seat:</strong> ₹<?php echo $bus['price']; ?></p>
                    <hr>
                    <form method="POST" id="booking-form">
                        <p><strong>Selected Seats:</strong> <span id="selected-seats-display">None</span></p>
                        <p><strong>Total Price:</strong> ₹<span id="total-price-display">0</span></p>
                        <input type="hidden" name="seats" id="hidden-seats">
                        <input type="hidden" name="confirm_booking" value="1">
                        <button type="button" id="confirm-booking-btn" class="btn btn-primary btn-block mt-4">Confirm Booking</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const seats = document.querySelectorAll('.seat:not(.booked)');
    const selectedSeatsDisplay = document.getElementById('selected-seats-display');
    const totalPriceDisplay = document.getElementById('total-price-display');
    const hiddenSeatsInput = document.getElementById('hidden-seats');
    const confirmBtn = document.getElementById('confirm-booking-btn');

    const pricePerSeat = <?php echo $bus['price']; ?>;
    let selectedSeats = [];

    seats.forEach(seat => {
        seat.addEventListener('click', () => {
            const seatNumber = seat.dataset.seatNumber;
            if (seat.classList.contains('selected')) {
                seat.classList.remove('selected');
                selectedSeats = selectedSeats.filter(s => s !== seatNumber);
            } else {
                seat.classList.add('selected');
                selectedSeats.push(seatNumber);
            }
            updateSummary();
        });
    });

    function updateSummary() {
        selectedSeatsDisplay.textContent = selectedSeats.length > 0 ? selectedSeats.join(', ') : 'None';
        totalPriceDisplay.textContent = selectedSeats.length * pricePerSeat;
        hiddenSeatsInput.value = selectedSeats.join(',');
    }

    confirmBtn.addEventListener('click', () => {
        if (selectedSeats.length === 0) {
            Swal.fire({
                title: 'No Seats Selected',
                text: 'Please select at least one seat to proceed.',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return;
        }

        Swal.fire({
            html: `
                <div class="popup-container">
                    <div class="popup-header">
                        <h4>Confirm Your Booking</h4>
                    </div>
                    <div class="popup-body">
                        <p><strong>Bus:</strong> <?php echo $bus['name']; ?></p>
                        <p><strong>From:</strong> <?php echo get_city_name($bus['from_city_id']); ?> <strong>To:</strong> <?php echo get_city_name($bus['to_city_id']); ?></p>
                        <p><strong>Time:</strong> <?php echo date('h:i A', strtotime($bus['departure_time'])); ?> - <?php echo date('h:i A', strtotime($bus['arrival_time'])); ?></p>
                        <p><strong>Total Seats:</strong> ${selectedSeats.length}</p>
                        <p><strong>Seats:</strong> ${selectedSeats.join(', ')}</p>
                        <p><strong>Total Price:</strong> ₹${selectedSeats.length * pricePerSeat}</p>
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Confirm',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('booking-form').submit();
            }
        });
    });
});
</script>

<?php include_once 'templates/footer.php'; ?>