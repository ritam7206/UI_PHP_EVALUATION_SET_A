<?php
require_once 'helpers.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

require_once 'db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $statement = $conn->prepare('SELECT id, full_name, password FROM users WHERE email = ?');
    $statement->bind_param('s', $email);
    $statement->execute();
    $statement->bind_result($userId, $fullName, $passwordHash);

    if ($statement->fetch() && password_verify($password, $passwordHash)) {
        $statement->close();
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $fullName;
        $_SESSION['show_welcome'] = true;
        header('Location: dashboard.php');
        exit;
    }

    $statement->close();
    $error = 'Invalid email or password.';
}
$flash = take_flash();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in | GreenLeaf</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body class="auth-page">
<main class="container py-5">
    <div class="auth-card card shadow-sm mx-auto">
        <div class="card-body p-4 p-md-5">
            <a class="brand text-decoration-none" href="login.php">GreenLeaf</a>
            <h1 class="h3 mt-3 mb-4">Welcome back</h1>
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger"><?= h($error) ?></div>
            <?php endif; ?>
            <?php if ($flash): ?>
                <div class="alert alert-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
            <?php endif; ?>
            <form method="post" action="login.php">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control" id="email" name="email" type="email" autocomplete="email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <button class="btn btn-success w-100" type="submit">Log in</button>
            </form>
            <p class="mb-0 mt-3 text-center">New to GreenLeaf? <a href="register.php">Create an account</a></p>
        </div>
    </div>
</main>
</body>
</html>
