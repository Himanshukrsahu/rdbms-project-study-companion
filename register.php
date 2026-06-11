<?php
// register.php – Creates a new user account in Oracle DB
// Called via AJAX POST from login.html (Register tab)
// Expected JSON body: { first_name, last_name, email, password, confirm_password }

header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/config.php';

// ── 1. Parse request body ────────────────────────────────────
$raw  = json_decode(file_get_contents('php://input'), true);
$data = $raw ?: $_POST;

$firstName = trim($data['first_name'] ?? '');
$lastName  = trim($data['last_name']  ?? '');
$email     = strtolower(trim($data['email']    ?? ''));
$password  = $data['password']         ?? '';
$confirm   = $data['confirm_password'] ?? '';

// ── 2. Server-side validation ────────────────────────────────
if (!$firstName || !$lastName)        jsonError('First and last name are required.');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) jsonError('Please enter a valid email address.');
if (strlen($password) < 8)            jsonError('Password must be at least 8 characters.');
if ($password !== $confirm)           jsonError('Passwords do not match.');

// ── 3. Check for duplicate email ────────────────────────────
$conn = getDB();

$chkSql  = 'SELECT COUNT(*) AS CNT FROM users WHERE email = :email';
$chkStmt = oraExec($conn, $chkSql, [':email' => $email]);
$row     = oci_fetch_assoc($chkStmt);
oci_free_statement($chkStmt);

if ((int)$row['CNT'] > 0) {
    jsonError('An account with this email already exists.');
}

// ── 4. Hash password & insert ────────────────────────────────
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

$insertSql = "INSERT INTO users
                (first_name, last_name, email, password_hash, role, is_active, created_at)
              VALUES
                (:first_name, :last_name, :email, :password_hash, 'user', 1, CURRENT_TIMESTAMP)";

$binds = [
    ':first_name'    => $firstName,
    ':last_name'     => $lastName,
    ':email'         => $email,
    ':password_hash' => $hash,
];

oraExec($conn, $insertSql, $binds, autoCommit: true);

// ── 5. Respond ───────────────────────────────────────────────
jsonOk(['message' => 'Account created! Please log in.']);