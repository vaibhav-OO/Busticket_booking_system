<?php
session_start();
include_once 'includes/db.php';
include_once 'includes/functions.php';
include_once 'templates/header.php';

$cities = get_all('cities');
?>

<div class="gradient-bg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <h1 class="display-4"> Stay online not in line </h1>
                <p class="lead">Book bus tickets with ease and convenience.</p>
            </div>
        </div>
    </div>
</div>

<div class="search-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="search-card">
                    <form action="search.php" method="GET">
                        <div class="row no-gutters align-items-center">
                            <div class="col-md-5">
                                <div class="form-group mb-0 position-relative">
                                    <i class="fas fa-map-marker-alt input-icon"></i>
                                    <select name="from_city" id="from_city" class="form-control form-control-lg premium-select" required>
                                        <option value="">FROM</option>
                                        <?php foreach ($cities as $city) : ?>
                                            <option value="<?php echo $city['id']; ?>"><?php echo $city['name']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-1 text-center">
                                <button type="button" id="swap-btn" class="btn btn-light rounded-circle"><i class="fas fa-exchange-alt"></i></button>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group mb-0 position-relative">
                                     <i class="fas fa-map-marker-alt input-icon"></i>
                                    <select name="to_city" id="to_city" class="form-control form-control-lg premium-select" required>
                                        <option value="">TO</option>
                                        <?php foreach ($cities as $city) : ?>
                                            <option value="<?php echo $city['id']; ?>"><?php echo $city['name']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <button type="submit" class="btn btn-primary btn-lg btn-block search-btn"><i class="fas fa-search"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('swap-btn').addEventListener('click', function() {
    const fromCity = document.getElementById('from_city');
    const toCity = document.getElementById('to_city');
    const fromValue = fromCity.value;
    fromCity.value = toCity.value;
    toCity.value = fromValue;
});
</script>


<?php include_once 'templates/footer.php'; ?>
