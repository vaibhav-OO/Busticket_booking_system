<?php
session_start();
include_once 'includes/db.php';
include_once 'includes/functions.php';
include_once 'templates/header.php';

if (!isset($_GET['from_city']) || !isset($_GET['to_city'])) {
    header('Location: index.php');
    exit();
}

$from_city = $_GET['from_city'];
$to_city = $_GET['to_city'];

$stmt = $pdo->prepare("SELECT * FROM buses WHERE from_city_id = ? AND to_city_id = ? ORDER BY departure_time ASC");
$stmt->execute([$from_city, $to_city]);
$buses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container">
    <h2 class="my-4">Buses from <?php echo get_city_name($from_city); ?> to <?php echo get_city_name($to_city); ?></h2>

    <div class="row" >
        <div class="col-md-12">
            <?php if (count($buses) > 0) : ?>
                <?php foreach ($buses as $bus) : ?>
                    <?php
                        $total_seats = 18;
                        $booked_seats = get_booked_seats_count($bus['id']);
                        $available_seats = $total_seats - $booked_seats;
                    ?>
                    <div class="bus-ticket">
                        <div class="row align-items-center p-3">
                            <div class="col-md-3">
                                <h5 class="mb-0"><?php echo $bus['name']; ?></h5>
                                <small class="text-muted">AC Sleeper (2+1)</small>
                            </div>
                            <div class="col-md-2 text-center">
                                <h6 class="mb-0"><?php echo date('H:i', strtotime($bus['departure_time'])); ?></h6>
                                <small class="text-muted"><?php echo get_city_name($bus['from_city_id']); ?></small>
                            </div>
                            <div class="col-md-1 text-center">
                                <!-- Duration calculation might not be accurate with only time -->
                            </div>
                            <div class="col-md-2 text-center">
                                <h6 class="mb-0"><?php echo date('H:i', strtotime($bus['arrival_time'])); ?></h6>
                                <small class="text-muted"><?php echo get_city_name($bus['to_city_id']); ?></small>
                            </div>
                            <div class="col-md-2 text-center">
                                <h5 class="mb-0">₹<?php echo $bus['price']; ?></h5>
                                <small class="text-muted"><?php echo $available_seats; ?> seats available</small>
                            </div>
                            <div class="col-md-2">
                                <a href="booking.php?bus_id=<?php echo $bus['id']; ?>" class="btn-book">Book Seats</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="alert alert-warning text-center">
                    <h4>No buses found for this route.</h4>
                    <p>We couldn't find any buses running between <?php echo get_city_name($from_city); ?> and <?php echo get_city_name($to_city); ?>.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include_once 'templates/footer.php'; ?>
