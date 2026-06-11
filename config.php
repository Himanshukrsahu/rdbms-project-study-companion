<?php
// config.php – Oracle DB connection via OCI8
// ⚠️  Edit these values before deploying

define('ORA_USER',     'system');
define('ORA_PASS',     '123');
define('ORA_DSN',      'localhost/FREE');

/**
 * Returns a persistent Oracle connection.
 * Requires the OCI8 PHP extension (php-oci8 / oracle-instantclient).
 */
function getDB() {
    static $conn = null;
    if ($conn === null) {
        $conn = oci_pconnect(ORA_USER, ORA_PASS, ORA_DSN, 'AL32UTF8');
        if (!$conn) {
            $e = oci_error();
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'DB connection failed: ' . $e['message']]);
            exit;
        }
    }
    return $conn;
}

// Helper: execute a statement and return OCI resource or die with JSON error
function oraExec($conn, string $sql, array $binds = [], bool $autoCommit = false) {
    $stmt = oci_parse($conn, $sql);
    if (!$stmt) {
        $e = oci_error($conn);
        jsonError($e['message']);
    }
    // OCI8 requires binding by reference — loop over the array by reference
    foreach ($binds as $key => &$val) {
        oci_bind_by_name($stmt, $key, $val, -1);
    }
    unset($val); // break the reference after the loop
    $mode = $autoCommit ? OCI_COMMIT_ON_SUCCESS : OCI_DEFAULT;
    if (!oci_execute($stmt, $mode)) {
        $e = oci_error($stmt);
        jsonError($e['message']);
    }
    return $stmt;
}

function jsonError(string $msg, int $code = 400): never {
    http_response_code($code);
    echo json_encode(['success' => false, 'message' => $msg]);
    exit;
}

function jsonOk(array $payload = []): never {
    echo json_encode(array_merge(['success' => true], $payload));
    exit;
}