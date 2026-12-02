<?php 

    require_once 'config/auth.php';


    $name= '';
    $email = '';

    $errors = ['name'=>'','email'=>'', 'password'=>'' ];

        if (isset($_POST['submit'])) {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');
            // $passwordTwo = $_POST['password-2'];

            if ($name === '') $errors['name']     = 'Name required';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Valid email required';
            if (strlen($password) < 8)$errors['password'] = 'Password must be 8+ chars';

            // let us see if the email is free to be registered

            if (!$errors['email']) {
            $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email= ? LIMIT 1");
            mysqli_stmt_bind_param($stmt, 's', $email);
            $result = mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            if (mysqli_stmt_num_rows($stmt)) {
                $errors['email'] = 'email aready used!...'; 
            }

            }
            if (!array_filter($errors)) {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users SET name = ?, email = ?, password = ?";                
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $passwordHash);

                if (mysqli_stmt_execute($stmt)) {
                    header('Location:login.php');
                    exit;
                }else{
                    echo ' Query error: '. mysqli_error($conn);
                }

            }

        }

        $pageTitle = 'Register';


?>

<?php include('template/head.php')?>
<?php include('partials/nav.php')?>


<div class="container">
    <h1>Register</h1>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
        
        <div class="input-field">
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>">
            <label for="name" class="<?php echo $name ? 'active' : ''; ?>">Name</label>
            <span class="red-text"><?php echo $errors['name']; ?></span>
        </div>
        <div class="input-field">
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <label for="email" class="<?php echo $email ? 'active' : ''; ?>">Email</label>
            <span class="red-text"><?php echo $errors['email']; ?></span>
        </div>
        <div class="input-field">
            <input type="password" id="password" name="password">
            <label for="password">Password</label>
            <span class="red-text"><?php echo $errors['password']; ?></span>
        </div>
        <button class="btn deep-orange" type="submit" name="submit">Register</button>
        <a href="login.php" class="btn-flat">Already have an account?</a>
    </form>
</div>

<?php include('template/footer.php'); ?>