<?php
$pageTitle = 'Sign Up';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $phone = $_POST['phone'] ?? '';

    if (create_user($name, $email, $password, $phone)) {
        set_flash('success', 'Account created! Please log in.');
        redirect('login.php');
    } else {
        set_flash('danger', 'Email already exists or error creating account');
    }
}

include __DIR__ . '/includes/header.php';
?>

<section style="max-width: 400px; margin: 40px auto;">
    <h1 class="section-title">Create Account</h1>

    <form method="post">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div class="form-group">
            <label>Phone (Optional)</label>
            <input type="text" name="phone">
        </div>

        <button type="submit" class="btn btn-full">Create Account</button>
    </form>

    <p style="text-align: center; margin-top: 20px;">
        Already have an account? <a href="<?php echo site_url('login.php'); ?>">Sign in here</a>
    </p>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
