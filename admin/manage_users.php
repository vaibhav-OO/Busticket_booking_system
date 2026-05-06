<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit();
}
include_once '../includes/db.php';
include_once '../includes/functions.php';
include_once '../templates/admin_header.php';

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    delete_user($_POST['id']);
    header('Location: manage_users.php');
    exit();
}

$users = get_all('users');
?>

<div class="table-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Manage Users</h3>
    </div>
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user) : ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo $user['name']; ?></td>
                    <td><?php echo $user['email']; ?></td>
                    <td>
                        <span class="badge badge-<?php echo ($user['is_admin']) ? 'primary' : 'secondary'; ?>">
                            <?php echo ($user['is_admin']) ? 'Admin' : 'User'; ?>
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-info" data-toggle="modal" data-target="#userBookingsModal-<?php echo $user['id']; ?>">View Bookings</button>
                        <form method="POST" class="d-inline delete-form">
                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                            <button type="submit" name="delete_user" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php foreach ($users as $user) : ?>
<!-- User Bookings Modal -->
<div class="modal fade" id="userBookingsModal-<?php echo $user['id']; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bookings for <?php echo $user['name']; ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?php $bookings = get_user_bookings($user['id']); ?>
                <?php if (count($bookings) > 0) : ?>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Bus</th>
                                <th>Route</th>
                                <th>Seats</th>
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
                                    <td><?php echo $bus['name']; ?></td>
                                    <td><?php echo get_city_name($bus['from_city_id']); ?> to <?php echo get_city_name($bus['to_city_id']); ?></td>
                                    <td><?php echo $booking['seats']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else : ?>
                    <p class="text-center">No bookings found for this user.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>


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
