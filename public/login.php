<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            redirect('index.php');
        } else {
            $error = "Invalid credentials.";
        }
    }
}

include '../includes/header.php';
?>

<div class="card fade-in" style="max-width: 400px; margin: 3rem auto;">
    <h2 class="text-center" style="margin-bottom: 2rem;">Welcome Back</h2>
    
    <?php if ($error): ?>
        <div style="background: rgba(255, 183, 178, 0.2); color: #d63031; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; text-align: center;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">Login</button>
    </form>
    
    <div class="text-center mt-4">
        <p style="color: #64748b;">Don't have an account? <a href="register.php" style="color: #89CFF0; font-weight: 600;">Register here</a></p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
