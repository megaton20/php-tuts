<?php
require_once 'config/auth.php';

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

csrf_check(); 

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $stmt = mysqli_prepare($conn, "SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {
            //  credentials ok — create session
            unset($user['password']); // never put the hash in session

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user']    = $user; // id, name, email, role

            // Prevent session fixation: issue a new id
            session_regenerate_id(true);

            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid email or password';
        }
    } else {
        $error = 'Email and password required';
    }
}

$pageTitle = 'Login';
?>


<?php include('template/head.php'); ?>
<body>
<?php include('partials/nav.php'); ?>

<div class="container">
    <h1>Login</h1>
    <?php if ($error): ?>
        <p class="red-text"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <div class="input-field">
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <label for="email" class="<?php echo $email ? 'active' : ''; ?>">Email</label>
        </div>
        <div class="input-field">
            <input type="password" id="password" name="password">
            <label for="password">Password</label>
        </div>
        <button class="btn deep-orange" type="submit">Login</button>
        <a href="register.php" class="btn-flat">Register</a>
    </form>
</div>

<?php include('template/footer.php'); ?>
