<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit();
}
// Admin Dashboard
include_once '../includes/db.php';
include_once '../includes/functions.php';
include_once '../templates/admin_header.php';

// Chart Data
// User Registration Chart (Last 7 Days)
$user_chart_data = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE DATE(created_at) = ?");
    $stmt->execute([$date]);
    $user_chart_data['labels'][] = date('D', strtotime($date));
    $user_chart_data['data'][] = $stmt->fetchColumn();
}

// Daily Booking Chart (Last 7 Days)
$booking_chart_data = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE DATE(booking_time) = ?");
    $stmt->execute([$date]);
    $booking_chart_data['labels'][] = date('D', strtotime($date));
    $booking_chart_data['data'][] = $stmt->fetchColumn();
}
?>

<div class="row">
    <div class="col-md-4">
        <a href="manage_users.php" class="dashboard-card-link">
            <div class="dashboard-card">
                <div class="card-icon"><i class="fas fa-users"></i></div>
                <h5>Total Users</h5>
                <h3><?php echo count_total('users'); ?></h3>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="manage_bookings.php" class="dashboard-card-link">
            <div class="dashboard-card">
                <div class="card-icon"><i class="fas fa-ticket-alt"></i></div>
                <h5>Total Bookings</h5>
                <h3><?php echo count_total('bookings'); ?></h3>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="manage_buses.php" class="dashboard-card-link">
            <div class="dashboard-card">
                <div class="card-icon"><i class="fas fa-bus"></i></div>
                <h5>Total Buses</h5>
                <h3><?php echo count_total('buses'); ?></h3>
            </div>
        </a>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-6">
        <div class="chart-container">
            <canvas id="userRegistrationChart"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="chart-container">
            <canvas id="dailyBookingChart"></canvas>
        </div>
    </div>
</div>

<script>
    // Chart.js Global Configuration
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = '#3F3D56';

    // User Registration Chart
    const userCtx = document.getElementById('userRegistrationChart').getContext('2d');
    const userRegistrationChart = new Chart(userCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($user_chart_data['labels']); ?>,
            datasets: [{
                label: 'New Users',
                data: <?php echo json_encode($user_chart_data['data']); ?>,
                backgroundColor: 'rgba(108, 99, 255, 0.5)',
                borderColor: 'rgba(108, 99, 255, 1)',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Daily Booking Chart
    const bookingCtx = document.getElementById('dailyBookingChart').getContext('2d');
    const dailyBookingChart = new Chart(bookingCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($booking_chart_data['labels']); ?>,
            datasets: [{
                label: 'Bookings',
                data: <?php echo json_encode($booking_chart_data['data']); ?>,
                fill: true,
                backgroundColor: 'rgba(0, 209, 178, 0.1)',
                borderColor: 'rgba(0, 209, 178, 1)',
                tension: 0.4
            }]
        },
        options: {
             plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>

<?php include_once '../templates/admin_footer.php'; ?>
