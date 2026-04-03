<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/bootstrap.css">
  <link rel="icon" href="img/favicon.png" type="image/png" />
  <title><?php echo isset($title) ? htmlspecialchars($title) : 'Algoma University'; ?></title>
</head>
<body>


<header>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">Algoma University</a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNavAltMarkup"
        aria-controls="navbarNavAltMarkup"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
        
        <div class="navbar-nav me-auto">
          <a class="nav-link active" aria-current="page" href="index.php">Home</a>
          <a class="nav-link" href="labsolutions.php">Lab Solutions</a>
        </div>

      
        <div class="d-flex gap-2">
          <a href="signupform.php" class="btn btn-primary btn-sm">Sign Up</a>
          <a href="loginform.php" class="btn btn-info btn-sm">Login</a>
          <a href="logout.php" class="btn btn-secondary btn-sm">Logout</a>
        </div>
      </div>
    </div>
  </nav>
</header>