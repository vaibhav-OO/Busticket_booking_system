<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit();
}
include_once '../includes/db.php';
include_once '../includes/functions.php';
include_once '../templates/admin_header.php';

// Handle Cancel and Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['cancel_booking'])) {
        cancel_booking($_POST['id']);
        header('Location: manage_bookings.php');
        exit();
    }
    if (isset($_POST['delete_booking'])) {
        delete_booking($_POST['id']);
        header('Location: manage_bookings.php');
        exit();
    }
}

$bookings = get_all('bookings');
?>

<div class="table-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Manage Bookings</h3>
    </div>
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Bus</th>
                <th>Seats</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Booking Time</th>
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
                    <td><?php echo get_user_name($booking['user_id']); ?></td>
                    <td><?php echo get_bus_name($booking['bus_id']); ?></td>
                    <td><?php echo $booking['seats']; ?></td>
                    <td>₹<?php echo $booking['total_price']; ?></td>
                    <td>
                        <span class="badge badge-<?php echo ($booking['status'] === 'confirmed') ? 'success' : 'danger'; ?>">
                            <?php echo ucfirst($booking['status']); ?>
                        </span>
                    </td>
                    <td><?php echo date('d M, Y H:i', strtotime($booking['booking_time'])); ?></td>
                    <td>
                        <button class="btn btn-sm btn-info view-booking-btn"
                                data-booking-id="<?php echo $booking['id']; ?>"
                                data-bus-name="<?php echo $bus['name']; ?>"
                                data-from-city="<?php echo get_city_name($bus['from_city_id']); ?>"
                                data-to-city="<?php echo get_city_name($bus['to_city_id']); ?>"
                                data-departure-time="<?php echo date('h:i A', strtotime($bus['departure_time'])); ?>"
                                data-arrival-time="<?php echo date('h:i A', strtotime($bus['arrival_time'])); ?>"
                                data-seats="<?php echo $booking['seats']; ?>"
                                data-total-price="<?php echo $booking['total_price']; ?>"
                                data-user-name="<?php echo get_user_name($booking['user_id']); ?>">
                            View
                        </button>
                        <?php if ($booking['status'] === 'cancelled') : ?>
                            <form method="POST" class="d-inline delete-booking-form">
                                <input type="hidden" name="id" value="<?php echo $booking['id']; ?>">
                                <button type="submit" name="delete_booking" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        <?php else : ?>
                            <form method="POST" class="d-inline cancel-form">
                                <input type="hidden" name="id" value="<?php echo $booking['id']; ?>">
                                <button type="submit" name="cancel_booking" class="btn btn-sm btn-warning">Cancel</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
    // SweetAlert for cancel confirmation
    document.querySelectorAll('.cancel-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const bookingId = this.querySelector('input[name="id"]').value;

            Swal.fire({
                title: 'Are you sure?',
                text: "You are about to cancel this booking.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, cancel it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    const newForm = document.createElement('form');
                    newForm.method = 'POST';
                    newForm.action = 'manage_bookings.php';

                    const idInput = document.createElement('input');
                    idInput.type = 'hidden';
                    idInput.name = 'id';
                    idInput.value = bookingId;
                    newForm.appendChild(idInput);

                    const actionInput = document.createElement('input');
                    actionInput.type = 'hidden';
                    actionInput.name = 'cancel_booking';
                    actionInput.value = '1';
                    newForm.appendChild(actionInput);

                    document.body.appendChild(newForm);
                    newForm.submit();
                }
            })
        });
    });

    // SweetAlert for delete confirmation
    document.querySelectorAll('.delete-booking-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const bookingId = this.querySelector('input[name="id"]').value;

            Swal.fire({
                title: 'Are you sure?',
                text: "You are about to permanently delete this booking record.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                     const newForm = document.createElement('form');
                    newForm.method = 'POST';
                    newForm.action = 'manage_bookings.php';

                    const idInput = document.createElement('input');
                    idInput.type = 'hidden';
                    idInput.name = 'id';
                    idInput.value = bookingId;
                    newForm.appendChild(idInput);

                    const actionInput = document.createElement('input');
                    actionInput.type = 'hidden';
                    actionInput.name = 'delete_booking';
                    actionInput.value = '1';
                    newForm.appendChild(actionInput);

                    document.body.appendChild(newForm);
                    newForm.submit();
                }
            })
        });
    });

    // View booking popup logic
    document.querySelectorAll('.view-booking-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const bookingId = this.dataset.bookingId;
            const busName = this.dataset.busName;
            const fromCity = this.dataset.fromCity;
            const toCity = this.dataset.toCity;
            const departureTime = this.dataset.departureTime;
            const arrivalTime = this.dataset.arrivalTime;
            const seats = this.dataset.seats;
            const totalPrice = this.dataset.totalPrice;
            const userName = this.dataset.userName;

            Swal.fire({
                html: `
                    <div class="popup-container">
                        <div class="popup-header">
                            <h4>Booking ID: ${bookingId}</h4>
                            <p>User: ${userName}</p>
                        </div>
                        <div class="popup-body">
                            <p><strong>Bus:</strong> ${busName}</p>
                            <p><strong>From:</strong> ${fromCity} <strong>To:</strong> ${toCity}</p>
                            <p><strong>Time:</strong> ${departureTime} - ${arrivalTime}</p>
                            <p><strong>Seats:</strong> ${seats}</p>
                            <p><strong>Total Price:</strong> ₹${totalPrice}</p>
                        </div>
                    </div>
                `,
                showConfirmButton: true,
                confirmButtonText: 'Close',
                width: '450px'
            });
        });
    });
</script>

<?php include_once '../templates/admin_footer.php'; ?>
