<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit();
}
include_once '../includes/db.php';
include_once '../includes/functions.php';
include_once '../templates/admin_header.php';

$message = '';
$message_type = '';

// Handle Add, Edit, Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_bus'])) {
        if ($_POST['from_city'] == $_POST['to_city']) {
            $message = 'From city and to city cannot be the same.';
            $message_type = 'danger';
        } elseif (add_bus($_POST['name'], $_POST['from_city'], $_POST['to_city'], $_POST['departure_time'], $_POST['arrival_time'], $_POST['price'], 18)) {
            $message = 'Bus added successfully!';
            $message_type = 'success';
        } else {
            $message = 'Failed to add bus.';
            $message_type = 'danger';
        }
    } elseif (isset($_POST['update_bus'])) {
        if ($_POST['from_city'] == $_POST['to_city']) {
            $message = 'From city and to city cannot be the same.';
            $message_type = 'danger';
        } elseif (update_bus($_POST['id'], $_POST['name'], $_POST['from_city'], $_POST['to_city'], $_POST['departure_time'], $_POST['arrival_time'], $_POST['price'], 18)) {
            $message = 'Bus updated successfully!';
            $message_type = 'success';
        } else {
            $message = 'Failed to update bus.';
            $message_type = 'danger';
        }
    } elseif (isset($_POST['delete_bus'])) {
        if (delete_bus($_POST['id'])) {
            $message = 'Bus deleted successfully!';
            $message_type = 'success';
        } else {
            $message = 'Cannot delete bus as it has bookings.';
            $message_type = 'danger';
        }
    }
}

$buses = get_all('buses');
$cities = get_all('cities');
?>

<div class="table-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Manage Buses</h3>
        <button class="btn btn-primary" data-toggle="modal" data-target="#addBusModal">Add New Bus</button>
    </div>
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>From</th>
                <th>To</th>
                <th>Departure</th>
                <th>Arrival</th>
                <th>Price</th>
                <th>Seats</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($buses as $bus) : ?>
                <tr>
                    <td><?php echo $bus['id']; ?></td>
                    <td><?php echo $bus['name']; ?></td>
                    <td><?php echo get_city_name($bus['from_city_id']); ?></td>
                    <td><?php echo get_city_name($bus['to_city_id']); ?></td>
                    <td><?php echo date('H:i', strtotime($bus['departure_time'])); ?></td>
                    <td><?php echo date('H:i', strtotime($bus['arrival_time'])); ?></td>
                    <td>₹<?php echo $bus['price']; ?></td>
                    <td><?php echo $bus['seats']; ?></td>
                    <td>
                        <button class="btn btn-sm btn-info" data-toggle="modal" data-target="#editBusModal-<?php echo $bus['id']; ?>">Edit</button>
                        <form method="POST" class="d-inline delete-form">
                            <input type="hidden" name="id" value="<?php echo $bus['id']; ?>">
                            <button type="submit" name="delete_bus" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>

                <!-- Edit Bus Modal -->
                <div class="modal fade" id="editBusModal-<?php echo $bus['id']; ?>" tabindex="-1" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="popup-header">
                                <h5 class="modal-title">Edit Bus</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form method="POST">
                                    <input type="hidden" name="id" value="<?php echo $bus['id']; ?>">
                                    <!-- Form fields pre-filled with bus data -->
                                    <div class="form-group">
                                        <label>Bus Name</label>
                                        <input type="text" name="name" class="form-control" value="<?php echo $bus['name']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>From City</label>
                                        <select name="from_city" class="form-control" required>
                                            <?php foreach ($cities as $city) : ?>
                                                <option value="<?php echo $city['id']; ?>" <?php echo ($city['id'] == $bus['from_city_id']) ? 'selected' : ''; ?>><?php echo $city['name']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                     <div class="form-group">
                                        <label>To City</label>
                                        <select name="to_city" class="form-control" required>
                                            <?php foreach ($cities as $city) : ?>
                                                <option value="<?php echo $city['id']; ?>" <?php echo ($city['id'] == $bus['to_city_id']) ? 'selected' : ''; ?>><?php echo $city['name']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Departure Time</label>
                                        <input type="time" name="departure_time" class="form-control" value="<?php echo $bus['departure_time']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Arrival Time</label>
                                        <input type="time" name="arrival_time" class="form-control" value="<?php echo $bus['arrival_time']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Price</label>
                                        <input type="number" name="price" class="form-control" value="<?php echo $bus['price']; ?>" required>
                                    </div>
                                    <button type="submit" name="update_bus" class="btn btn-primary">Update Bus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add Bus Modal -->
<div class="modal fade" id="addBusModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="popup-header">
                <h5 class="modal-title">Add New Bus</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <!-- Form fields for adding a new bus -->
                    <div class="form-group">
                        <label>Bus Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>From City</label>
                        <select name="from_city" class="form-control" required>
                             <option value="">Select City</option>
                            <?php foreach ($cities as $city) : ?>
                                <option value="<?php echo $city['id']; ?>"><?php echo $city['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>To City</label>
                        <select name="to_city" class="form-control" required>
                             <option value="">Select City</option>
                            <?php foreach ($cities as $city) : ?>
                                <option value="<?php echo $city['id']; ?>"><?php echo $city['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Departure Time</label>
                        <input type="time" name="departure_time" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Arrival Time</label>
                        <input type="time" name="arrival_time" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Price</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>
                    <button type="submit" name="add_bus" class="btn btn-primary">Add Bus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // SweetAlert for delete confirmation
    $('.delete-form').on('submit', function(e) {
        e.preventDefault();
        var form = this;
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>

<?php include_once '../templates/admin_footer.php'; ?>
