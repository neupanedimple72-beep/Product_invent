<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = "All fields are required.";
    } else {
        // Check if username exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = "Username already taken.";
        } else {
            // Hash password and insert
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            if ($stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)])) {
                $success = "Registration successful! <a href='login.php'>Login here</a>";
            } else {
                $error = "Registration failed.";
            }
        }
    }
}

include '../includes/header.php';
?>

<div class="card fade-in" style="max-width: 400px; margin: 3rem auto;">
    <h2 class="text-center" style="margin-bottom: 2rem;">Create Account</h2>
    
    <?php if ($error): ?>
        <div style="background: rgba(255, 183, 178, 0.2); color: #d63031; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; text-align: center;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div style="background: rgba(137, 207, 240, 0.2); color: #27ae60; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; text-align: center;">
            <?php echo $success; ?>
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
        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">Sign Up</button>
    </form>
    
    <div class="text-center mt-4">
        <p style="color: #64748b;">Already have an account? <a href="login.php" style="color: #89CFF0; font-weight: 600;">Login here</a></p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
