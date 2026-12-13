<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';

session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validate CSRF token
    if (!csrf_validate($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        $error = 'Invalid or missing security token. Please try again.';
    } else {

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = user_find($username);

        if ($user !== null && password_verify($password, $user['password_hash'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header('Location: dashboard.php', true, 302);
            exit;

        } else {
            http_response_code(401);
            $error = 'Invalid username or password.';
        }
    }
}

$token = csrf_token();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login</title>
</head>
<body>

    <h1>Login</h1>

    <?php if ($error !== ''): ?>
        <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="post" action="login.php">

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?>">

        <label>
            Username
            <input type="text" name="username" required>
        </label>
        <br>

        <label>
            Password
            <input type="password" name="password" required>
        </label>
        <br>

        <button type="submit">Login</button>

    </form>

    <p><a href="register.php">Register</a></p>

</body>
</html>
