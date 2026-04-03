<?php
session_start();

if (isset($_SESSION['user_name'])) {
    header('Location: labsolutions.php');
    exit;
}

$title = 'Sign Up';
include 'includes/header.php';
?>

<main>
  <div class="container py-4">

    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-danger">
        <?php echo htmlspecialchars($_GET['error']); ?>
      </div>
    <?php endif; ?>

    <form action="signup.php" method="POST">

      <!-- First Name & Last Name -->
      <div class="row mb-3">
        <div class="col-md-4">
          <label for="first_name" class="form-label">First Name</label>
          <input type="text" class="form-control" id="first_name" name="first_name" required />
        </div>
        <div class="col-md-4">
          <label for="last_name" class="form-label">Last Name</label>
          <input type="text" class="form-control" id="last_name" name="last_name" required />
        </div>
      </div>

      <!-- User Name & Email -->
      <div class="row mb-3">
        <div class="col-md-4">
          <label for="username" class="form-label">User Name</label>
          <input type="text" class="form-control" id="username" name="username" required />
        </div>
        <div class="col-md-4">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email" required />
        </div>
      </div>

      <!-- Password & Confirm Password -->
      <div class="row mb-3">
        <div class="col-md-4">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" id="password" name="password" required />
        </div>
        <div class="col-md-4">
          <label for="confirm_password" class="form-label">Confirm Password</label>
          <input type="password" class="form-control" id="confirm_password" name="confirm_password" required />
          <div id="password-match-msg" class="password-match-msg"></div>
        </div>
      </div>

      <!-- Address -->
      <div class="row mb-3">
        <div class="col-md-8">
          <label for="address" class="form-label">Address</label>
          <input type="text" class="form-control" id="address" name="address" />
        </div>
      </div>

      <!-- City, Province, Postal Code -->
      <div class="row mb-4">
        <div class="col-md-3">
          <label for="city" class="form-label">City</label>
          <input type="text" class="form-control" id="city" name="city" />
        </div>
        <div class="col-md-3">
          <label for="province" class="form-label">Province</label>
          <select class="form-select" id="province" name="province">
            <option value="">Choose...</option>
            <option value="AB">Alberta</option>
            <option value="BC">British Columbia</option>
            <option value="MB">Manitoba</option>
            <option value="NB">New Brunswick</option>
            <option value="NL">Newfoundland and Labrador</option>
            <option value="NS">Nova Scotia</option>
            <option value="NT">Northwest Territories</option>
            <option value="NU">Nunavut</option>
            <option value="ON">Ontario</option>
            <option value="PE">Prince Edward Island</option>
            <option value="QC">Quebec</option>
            <option value="SK">Saskatchewan</option>
            <option value="YT">Yukon</option>
          </select>
        </div>
        <div class="col-md-2">
          <label for="postal_code" class="form-label">Postal Code</label>
          <input type="text" class="form-control" id="postal_code" name="postal_code" maxlength="7" />
        </div>
      </div>

      <button type="submit" class="btn btn-primary" id="submit-btn">Submit</button>
    </form>
  </div>
</main>

<script src="js/passwordcheck.js"></script>
<?php include 'includes/footer.php'; ?>