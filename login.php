<?php
session_start();
include_once 'includes/db.php';
include_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $user = login_user($email, $password);

    if ($user) {
        if (isset($user['is_admin']) && $user['is_admin']) {
            $_SESSION['admin'] = $user;
            header('Location: admin/index.php');
        } else {
            $_SESSION['user'] = $user;
            header('Location: index.php');
        }
        exit();
    } else {
        $error = 'Invalid email or password';
    }
}

include_once 'templates/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header">
                    <h3 class="text-center font-weight-light my-4">Login</h3>
                </div>
                <div class="card-body">
                    <?php if (isset($error)) : ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block" style="background-color: #6C63FF; border-color: #6C63FF;">Login</button>
                    </form>
                </div>
                <div class="card-footer text-center">
                    <div class="small"><a href="register.php">Need an account? Sign up!</a></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once 'templates/footer.php'; ?>