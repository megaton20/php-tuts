<?php
require_once 'config/auth.php';
require_login();

// 1. Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('invalid approach!');
}
csrf_check(); 

// 2. Validate id
$id = (int) ($_POST['id'] ?? 0);
if ($id <= 0) {
    die('Invalid id');
}

// 3. Load the cookie
$stmt = mysqli_prepare($conn, "SELECT * FROM cookies WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $id);
mysqli_stmt_execute($stmt);
$cookie = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$cookie) {
    die('Cookie not found');
}

// 4. Authorization — reuse the policy function
if (!can_modify_cookie($cookie)) {
    http_response_code(403);
    die('You cannot delete this cookie');
}

// 5. Delete
$stmt = mysqli_prepare($conn, "DELETE FROM cookies WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    header('Location: index.php');
    exit;
} else {
    echo 'Query error: ' . mysqli_error($conn);
}