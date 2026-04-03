<?php
session_start();

// Already logged in
if (isset($_SESSION['user_name'])) {
    header('Location: labsolutions.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: loginform.php');
    exit;
}

// ── Database connection ──────────────────────────────────────────────────────
$host   = 'localhost';
$db     = 'myapp';
$user   = 'root';
$pass   = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

// ── Sanitize inputs ──────────────────────────────────────────────────────────
$email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$password = trim($_POST['password'] ?? '');

if (empty($email) || empty($password)) {
    header('Location: loginform.php?error=Please+fill+in+all+fields');
    exit;
}

// ── Retrieve user from DB ────────────────────────────────────────────────────
$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user_row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user_row) {
    header('Location: loginform.php?error=Invalid+email+or+password');
    exit;
}

// ── Verify password ──────────────────────────────────────────────────────────
$dbpassword = $user_row['password'];

if (password_verify($password, $dbpassword)) {
    // Password matches — create session
    session_regenerate_id(true);
    $_SESSION['user_name']  = $user_row['username'];
    $_SESSION['user_email'] = $user_row['email'];
    $_SESSION['user_id']    = $user_row['id'];

    header('Location: labsolutions.php');
    exit;
} else {
    header('Location: loginform.php?error=Invalid+email+or+password');
    exit;
}
