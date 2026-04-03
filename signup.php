<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: signupform.php');
    exit;
}

// ── Database connection ──────────────────────────────────────────────────────
$host    = 'localhost';
$db      = 'myapp';
$user    = 'root';
$pass    = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

// ── Sanitize / validate inputs ───────────────────────────────────────────────
$first_name  = htmlspecialchars(strip_tags(trim($_POST['first_name']  ?? '')));
$last_name   = htmlspecialchars(strip_tags(trim($_POST['last_name']   ?? '')));
$username    = htmlspecialchars(strip_tags(trim($_POST['username']    ?? '')));
$email       = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$password    = trim($_POST['password']         ?? '');
$confirm_pw  = trim($_POST['confirm_password'] ?? '');
$address     = htmlspecialchars(strip_tags(trim($_POST['address']     ?? '')));
$city        = htmlspecialchars(strip_tags(trim($_POST['city']        ?? '')));
$province    = htmlspecialchars(strip_tags(trim($_POST['province']    ?? '')));
$postal_code = htmlspecialchars(strip_tags(trim($_POST['postal_code'] ?? '')));

// Basic validation
if (empty($first_name) || empty($last_name) || empty($username) || empty($email) || empty($password)) {
    header('Location: signupform.php?error=Please+fill+in+all+required+fields');
    exit;
}

if ($password !== $confirm_pw) {
    header('Location: signupform.php?error=Passwords+do+not+match');
    exit;
}

if (strlen($password) < 8) {
    header('Location: signupform.php?error=Password+must+be+at+least+8+characters');
    exit;
}

// Check duplicate email
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    header('Location: signupform.php?error=Email+already+registered');
    exit;
}


$options        = ['cost' => 12];
$hashedPassword = password_hash($password, PASSWORD_DEFAULT, $options);

// ── Insert into database ──────────────────────────────────────────────────────
$sql = 'INSERT INTO users
        (first_name, last_name, username, email, password, address, city, province, postal_code)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $first_name,
    $last_name,
    $username,
    $email,
    $hashedPassword,
    $address,
    $city,
    $province,
    $postal_code
]);

// ── Start session and redirect ────────────────────────────────────────────────
session_regenerate_id(true);
$_SESSION['user_name']  = $username;
$_SESSION['user_email'] = $email;
$_SESSION['user_id']    = $pdo->lastInsertId();

header('Location: welcome.php');
exit;
