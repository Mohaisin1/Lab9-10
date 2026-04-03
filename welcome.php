<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header('Location: loginform.php');
    exit;
}

$title = 'Welcome!';
include 'includes/header.php';
?>

<main>
  <div class="member-banner">
    <h1> Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
    <p>Your account has been created successfully.</p>
    <a href="labsolutions.php" class="btn btn-light mt-2">Go to Lab Solutions →</a>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
