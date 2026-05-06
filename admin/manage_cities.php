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
    if (isset($_POST['add_city'])) {
        if (add_city($_POST['name'])) {
            $message = 'City added successfully!';
            $message_type = 'success';
        } else {
            $message = 'Failed to add city.';
            $message_type = 'danger';
        }
    } elseif (isset($_POST['update_city'])) {
        if (update_city($_POST['id'], $_POST['name'])) {
            $message = 'City updated successfully!';
            $message_type = 'success';
        } else {
            $message = 'Failed to update city.';
            $message_type = 'danger';
        }
    } elseif (isset($_POST['delete_city'])) {
        if (delete_city($_POST['id'])) {
            $message = 'City deleted successfully!';
            $message_type = 'success';
        } else {
            $message = 'Cannot delete city as it is used in buses.';
            $message_type = 'danger';
        }
    }
}

$cities = get_all('cities');
?>

<div class="table-wrapper">
    <?php if ($message) : ?>
        <div class="alert alert-<?php echo $message_type == 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
            <?php echo $message; ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Manage Cities</h3>
        <button class="btn btn-primary" data-toggle="modal" data-target="#addCityModal">Add New City</button>
    </div>
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cities as $city) : ?>
                <tr>
                    <td><?php echo $city['id']; ?></td>
                    <td><?php echo $city['name']; ?></td>
                    <td>
                        <button class="btn btn-sm btn-info" data-toggle="modal" data-target="#editCityModal-<?php echo $city['id']; ?>">Edit</button>
                        <form method="POST" class="d-inline delete-form">
                            <input type="hidden" name="id" value="<?php echo $city['id']; ?>">
                            <button type="submit" name="delete_city" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>

                <!-- Edit City Modal -->
                <div class="modal fade" id="editCityModal-<?php echo $city['id']; ?>" tabindex="-1" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="popup-header">
                                <h5 class="modal-title">Edit City</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form method="POST">
                                    <input type="hidden" name="id" value="<?php echo $city['id']; ?>">
                                    <div class="form-group">
                                        <label>City Name</label>
                                        <input type="text" name="name" class="form-control" value="<?php echo $city['name']; ?>" required>
                                    </div>
                                    <button type="submit" name="update_city" class="btn btn-primary">Update City</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add City Modal -->
<div class="modal fade" id="addCityModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="popup-header">
                <h5 class="modal-title">Add New City</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <div class="form-group">
                        <label>City Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <button type="submit" name="add_city" class="btn btn-primary">Add City</button>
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
