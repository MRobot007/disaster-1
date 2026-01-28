<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

redirect_if_admin_logged_in();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_id = trim($_POST['admin_id'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($admin_id) || empty($password)) {
        $error = 'Please enter admin ID and password.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, password_hash FROM admins WHERE admin_id = ?");
            $stmt->execute([$admin_id]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin_id;
                header("Location: /admin/index.php");
                exit;
            } else {
                $error = 'Invalid admin ID or password.';
            }
        } catch (PDOException $e) {
            $error = 'Login failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - RescueRoute AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Admin Portal</h1>
        <p class="subtitle">Secure access for authority responders.</p>

        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Admin ID</label>
                <input type="text" name="admin_id" required placeholder="admin01">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="********">
            </div>
            <button type="submit" class="btn-primary" style="background-color: #333;">Login</button>
        </form>
        
        <p style="margin-top: 24px; text-align: center; font-size: 14px;">
            <a href="/" style="color: #888; text-decoration: none;">Back to Community Portal</a>
        </p>
    </div>
</body>
</html>
