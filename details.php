<?php 

include('config/db.php');

if (!isset($_GET['id']) || preg_match('/^[0-9a-f\-]{36}$/i', $_GET['id'])) {
    die('invalid url for id');
}

$id = $_GET['id'];
$sql = "SELECT * FROM cookies WHERE id  = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $id); 
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$cookie = mysqli_fetch_assoc($result);

if (!$cookie) {
    die('no detail found for this cookie');
}
// $result = mysqli_query($conn, $sql);


?>



<?php include('template/head.php'); ?>
<?php include('partials/nav.php'); ?>

<div class="container">
    <h1><?php echo htmlspecialchars($cookie['name']); ?></h1>

    <div class="card">
        <div class="card-content">
            <p><strong>Description:</strong> <?php echo htmlspecialchars($cookie['discription']); ?></p>
            <p><strong>Ingredients:</strong> <?php echo htmlspecialchars($cookie['ingridient']); ?></p>
        </div>
    </div>

    <a class="btn waves-effect waves-light deep-orange" href="index.php">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>

    <?php if (can_modify_cookie($cookie)): ?>
    <a href="edit.php?id=<?php echo (int)$cookie['id']; ?>" class="btn deep-orange">Edit</a>
    <form method="POST" action="delete.php" style="display:inline">
        <input type="hidden" name="id" value="<?php echo (int)$cookie['id']; ?>">
        <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
            <button class="btn red" type="submit">Delete</button>
        </form>
    <?php endif; ?>

</div>

<?php include('template/footer.php'); ?>
