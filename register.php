<?php
require_once 'helpers.php';
require_once 'db.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();

    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $dob = $_POST['dob'] ?? '';
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $accountType = $_POST['account_type'] ?? '';
    $preferredContact = $_POST['preferred_contact'] ?? '';

    if (
        $fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $password === '' || $phone === '' || $dob === '' || $address === '' || $city === '' ||
        !in_array($accountType, ['customer', 'staff'], true) ||
        !in_array($preferredContact, ['email', 'phone', 'SMS'], true)
    ) {
        $error = 'Please complete every field with valid information.';
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $statement = $conn->prepare(
            'INSERT INTO users (full_name, email, password, phone, dob, address, city, account_type, preferred_contact)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $statement->bind_param(
            'sssssssss',
            $fullName,
            $email,
            $hashedPassword,
            $phone,
            $dob,
            $address,
            $city,
            $accountType,
            $preferredContact
        );

        try {
            $statement->execute();
            $statement->close();
            set_flash('success', 'Registration successful. You can now log in.');
            header('Location: login.php');
            exit;
        } catch (mysqli_sql_exception $exception) {
            $statement->close();
            if ((int) $exception->getCode() === 1062) {
                $error = 'An account with that email already exists.';
            } else {
                throw $exception;
            }
        }
    }
}
$flash = take_flash();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create account | GreenLeaf</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body class="auth-page">
<main class="container py-5">
    <div class="auth-card card shadow-sm mx-auto">
        <div class="card-body p-4 p-md-5">
            <a class="brand text-decoration-none" href="login.php">GreenLeaf</a>
            <h1 class="h3 mt-3 mb-4">Create your account</h1>
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger"><?= h($error) ?></div>
            <?php endif; ?>
            <?php if ($flash): ?>
                <div class="alert alert-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
            <?php endif; ?>
            <form method="post" action="register.php">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="full_name">Full name</label>
                        <input class="form-control" id="full_name" name="full_name" maxlength="100" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" id="email" name="email" type="email" maxlength="254" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control" id="password" name="password" type="password" minlength="8" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="phone">Phone number</label>
                        <input class="form-control" id="phone" name="phone" type="tel" maxlength="20" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="dob">Date of birth</label>
                        <input class="form-control" id="dob" name="dob" type="date" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="city">City</label>
                        <input class="form-control" id="city" name="city" maxlength="100" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="address">Address</label>
                        <textarea class="form-control" id="address" name="address" maxlength="200" rows="2" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="account_type">Account type</label>
                        <select class="form-select" id="account_type" name="account_type" required>
                            <option value="customer">Customer</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="preferred_contact">Preferred contact</label>
                        <select class="form-select" id="preferred_contact" name="preferred_contact" required>
                            <option value="email">Email</option>
                            <option value="phone">Phone</option>
                            <option value="SMS">SMS</option>
                        </select>
                    </div>
                </div>
                <button class="btn btn-success w-100 mt-4" type="submit">Register</button>
            </form>
            <p class="mb-0 mt-3 text-center">Already registered? <a href="login.php">Log in</a></p>
        </div>
    </div>
</main>
</body>
</html>
