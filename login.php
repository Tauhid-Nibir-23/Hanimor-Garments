<?php
$pageTitle = 'Login';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = authenticate($_POST['email'] ?? '', $_POST['password'] ?? '');
    if ($user) {
        $_SESSION['user'] = $user;
        set_flash('success', 'Welcome back!');
        redirect($user['role'] === 'admin' ? 'admin/index.php' : 'index.php');
    } else {
        set_flash('danger', 'Invalid email or password');
    }
}

include __DIR__ . '/includes/header.php';
?>

<section style="max-width: 400px; margin: 40px auto;">
    <h1 class="section-title">Sign In</h1>

    <form method="post">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" class="btn btn-full">Sign In</button>
    </form>

    <p style="text-align: center; margin-top: 20px;">
        Don't have an account? <a href="<?php echo site_url('signup.php'); ?>">Sign up here</a>
    </p>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
