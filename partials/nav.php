<?php
require_once __DIR__ . '/../config/auth.php';
$current = basename($_SERVER['PHP_SELF']);
?>

<nav class="deep-orange">
    <div class="nav-wrapper container">
        <a href="/tuts/index.php" class="brand-logo">
            <i class="fa-solid fa-cookie-bite"></i> Pompus
        </a>

        <a href="#" data-target="mobile-nav" class="sidenav-trigger">
            <i class="fa-solid fa-bars"></i>
        </a>

        <ul class="right hide-on-med-and-down">
            <li>
                <a href="/tuts/index.php" <?php echo $current === 'index.php' ? 'aria-current="page"' : ''; ?>>
                    Home
                </a>
            </li>

            <?php if (is_logged_in()): ?>
                <li><a href="/tuts/add.php">Add Cookie</a></li>

                <?php if (is_admin()): ?>
                    <li><a href="/tuts/admin.php">Admin</a></li>
                <?php endif; ?>

                <li>
                    <a href="/tuts/logout.php">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Logout (<?php echo htmlspecialchars(current_user()['name']); ?>)
                    </a>
                </li>
            <?php else: ?>
                <li><a href="/tuts/login.php">Login</a></li>
                <li><a href="/tuts/register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<ul class="sidenav" id="mobile-nav">
    <li><a href="/tuts/index.php">Home</a></li>

    <?php if (is_logged_in()): ?>
        <li><a href="/tuts/add.php">Add Cookie</a></li>

        <?php if (is_admin()): ?>
            <li><a href="/tuts/admin.php">Admin</a></li>
        <?php endif; ?>

        <li><a href="/tuts/logout.php">Logout (<?php echo htmlspecialchars(current_user()['name']); ?>)</a></li>
    <?php else: ?>
        <li><a href="/tuts/login.php">Login</a></li>
        <li><a href="/tuts/register.php">Register</a></li>
    <?php endif; ?>
</ul>