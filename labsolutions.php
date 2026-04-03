<?php
session_start();

// Access restriction – only logged-in users may view this page
if (!isset($_SESSION['user_name'])) {
    header('Location: loginform.php');
    exit;
}

$title = 'Lab Solutions';
include 'includes/header.php';
?>

<main>
  <div class="member-banner">
    <h1> Lab Solutions</h1>
    <p>Welcome to the members-only area, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>!</p>
    <p>Lab solutions and resources are available here.</p>
  </div>
</main>

<?php include 'includes/footer.php'; ?>