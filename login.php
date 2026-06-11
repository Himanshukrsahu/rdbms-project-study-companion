<?php
// login.php – Authenticates a user against Oracle DB
// Called via AJAX POST from login.html (Login tab)
// Expected JSON body: { email, password }

header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/config.php';

// ── 1. Parse request ─────────────────────────────────────────
$raw  = json_decode(file_get_contents('php://input'), true);
$data = $raw ?: $_POST;

$email    = strtolower(trim($data['email']    ?? ''));
$password = $data['password'] ?? '';

// ── 2. Basic validation ──────────────────────────────────────
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) jsonError('Please enter a valid email address.');
if (!$password)                                  jsonError('Password is required.');

// ── 3. Fetch user from Oracle ────────────────────────────────
$conn = getDB();

$sql  = 'SELECT id, first_name, last_name, password_hash, role, is_active
           FROM users
          WHERE email = :email';
$stmt = oraExec($conn, $sql, [':email' => $email]);
$user = oci_fetch_assoc($stmt);
oci_free_statement($stmt);

// ── 4. Verify credentials ────────────────────────────────────
if (!$user || !password_verify($password, $user['PASSWORD_HASH'])) {
    // Generic message – don't reveal which field is wrong
    jsonError('Invalid email or password.');
}

if (!(int)$user['IS_ACTIVE']) {
    jsonError('Your account has been deactivated. Please contact support.');
}

// ── 5. Update last_login timestamp ───────────────────────────
$updateSql = 'UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE id = :id';
oraExec($conn, $updateSql, [':id' => $user['ID']], autoCommit: true);

// ── 6. Start session ─────────────────────────────────────────
session_regenerate_id(true);
$_SESSION['user_id']    = (int)$user['ID'];
$_SESSION['first_name'] = $user['FIRST_NAME'];
$_SESSION['last_name']  = $user['LAST_NAME'];
$_SESSION['role']       = $user['ROLE'];

// ── 7. Respond with redirect URL ─────────────────────────────
jsonOk([
    'message'  => 'Login successful.',
    'redirect' => 'dashboard.php',
    'user'     => [
        'name' => $user['FIRST_NAME'] . ' ' . $user['LAST_NAME'],
        'role' => $user['ROLE'],
    ],
]);