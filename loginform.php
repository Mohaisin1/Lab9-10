<?php
session_start();

// Already logged in → redirect
if (isset($_SESSION['user_name'])) {
    header('Location: labsolutions.php');
    exit;
}

$title = 'Login';
include 'includes/header.php';
?>

<main>
  <div class="form-card">
    <h2>Login</h2>

    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-danger alert-box">
        <?php echo htmlspecialchars($_GET['error']); ?>
      </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input
          type="email"
          class="form-control"
          id="email"
          name="email"
          required
          
        />
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input
          type="password"
          class="form-control"
          id="password"
          name="password"
          required
         
        />
      </div>

      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>

    <p class="mt-3 text-center text-muted" style="font-size:0.9rem;">
      Don't have an account? <a href="signupform.php">Sign up</a>
    </p>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
