<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
include_once 'includes/db.php';
include_once 'includes/functions.php';

// Handle booking cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking'])) {
    cancel_booking($_POST['booking_id']);
    header('Location: my_bookings.php');
    exit();
}

include_once 'templates/header.php';

$user = $_SESSION['user'];
$bookings = get_user_bookings($user['id']);
?>

<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h2>My Bookings</h2>
        </div>
        <div class="card-body">
            <?php if (count($bookings) > 0) : ?>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Bus</th>
                            <th>Seats</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking) : ?>
                            <?php 
                                $stmt = $pdo->prepare("SELECT * FROM buses WHERE id = ?");
                                $stmt->execute([$booking['bus_id']]);
                                $bus = $stmt->fetch(PDO::FETCH_ASSOC);
                            ?>
                            <tr>
                                <td><?php echo $booking['id']; ?></td>
                                <td><?php echo get_bus_name($booking['bus_id']); ?></td>
                                <td><?php echo $booking['seats']; ?></td>
                                <td>₹<?php echo $booking['total_price']; ?></td>
                                <td>
                                    <span class="badge badge-<?php echo ($booking['status'] === 'confirmed') ? 'success' : 'danger'; ?>">
                                        <?php echo ucfirst($booking['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info view-booking-btn" 
                                            data-booking-id="<?php echo $booking['id']; ?>"
                                            data-bus-name="<?php echo $bus['name']; ?>"
                                            data-from-city="<?php echo get_city_name($bus['from_city_id']); ?>"
                                            data-to-city="<?php echo get_city_name($bus['to_city_id']); ?>"
                                            data-departure-time="<?php echo date('h:i A', strtotime($bus['departure_time'])); ?>"
                                            data-arrival-time="<?php echo date('h:i A', strtotime($bus['arrival_time'])); ?>"
                                            data-seats="<?php echo $booking['seats']; ?>"
                                            data-total-price="<?php echo $booking['total_price']; ?>">
                                        View
                                    </button>
                                    <?php if ($booking['status'] !== 'cancelled') : ?>
                                        <form method="POST" action="my_bookings.php" class="d-inline cancellation-form">
                                            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                            <button type="submit" name="cancel_booking" class="btn btn-sm btn-warning">Cancel</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p class="text-center">You have no bookings yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Cancellation form logic
    const cancellationForms = document.querySelectorAll('.cancellation-form');
    cancellationForms.forEach(form => {
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            const bookingId = this.querySelector('input[name="booking_id"]').value;

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, cancel it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    const newForm = document.createElement('form');
                    newForm.method = 'POST';
                    newForm.action = 'my_bookings.php';
                    // ... create and append inputs ...
                    document.body.appendChild(newForm);
                    newForm.submit();
                }
            })
        });
    });

    // View booking popup logic
    const viewBookingBtns = document.querySelectorAll('.view-booking-btn');
    viewBookingBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const bookingId = this.dataset.bookingId;
            const busName = this.dataset.busName;
            const fromCity = this.dataset.fromCity;
            const toCity = this.dataset.toCity;
            const departureTime = this.dataset.departureTime;
            const arrivalTime = this.dataset.arrivalTime;
            const seats = this.dataset.seats;
            const totalPrice = this.dataset.totalPrice;

            Swal.fire({
                html: `
                    <div class="popup-container">
                        <div class="popup-header">
                            <h4>${busName}</h4>
                            <p>${fromCity} to ${toCity}</p>
                        </div>
                        <div class="popup-body">
                            <div class="row">
                                <div class="col-6">
                                    <strong>DEPARTURE:</strong>
                                    <p>${departureTime}</p>
                                </div>
                                <div class="col-6">
                                    <strong>ARRIVAL:</strong>
                                    <p>${arrivalTime}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <strong>SEATS:</strong>
                                    <p>${seats}</p>
                                </div>
                                <div class="col-6">
                                    <strong>TOTAL PRICE:</strong>
                                    <p>₹${totalPrice}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                `,
                showConfirmButton: true,
                confirmButtonText: 'Close',
                width: '450px'
            });
        });
    });
});
</script>

<script>
    // SweetAlert for cancel confirmation
    document.querySelectorAll('.cancel-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, cancel it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            })
        });
    });
</script>

<?php include_once 'templates/footer.php'; ?>
