<?php
// dashboard_api.php – Serves dashboard data from Oracle DB
// Called by dashboard.html via AJAX: $.get('dashboard_api.php', {action:'get_stats'})

header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/config.php';

// ── Auth guard ───────────────────────────────────────────────
if (empty($_SESSION['user_id'])) {
    jsonError('Not authenticated.', 401);
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

match($action) {
    'get_stats'   => getStats(),
    'toggle_task' => toggleTask(),
    default       => jsonError('Unknown action.')
};

// ════════════════════════════════════════════════════════════
//  GET STATS  –  returns user info + study stats
// ════════════════════════════════════════════════════════════
function getStats(): void {
    $conn   = getDB();
    $userId = $_SESSION['user_id'];

    // ── User info ────────────────────────────────────────────
    $uSql  = 'SELECT first_name, last_name, role FROM users WHERE id = :id';
    $uStmt = oraExec($conn, $uSql, [':id' => $userId]);
    $user  = oci_fetch_assoc($uStmt);
    oci_free_statement($uStmt);

    if (!$user) jsonError('User not found.', 404);

    // ── Stats (hardcoded defaults until you build stats tables) ─
    // When you add real tables, replace these with SELECT queries.
    $stats = [
        'study_hours'   => 42,
        'avg_score'     => 87,
        'tasks_done'    => 18,
        'cards_mastered'=> 124,
    ];

    jsonOk([
        'user' => [
            'first_name' => $user['FIRST_NAME'],
            'last_name'  => $user['LAST_NAME'],
            'role'       => ucfirst($user['ROLE']) . ' Student',
        ],
        'stats' => $stats,
    ]);
}

// ════════════════════════════════════════════════════════════
//  TOGGLE TASK  –  mark a task done/undone
//  POST: { action: 'toggle_task', task_id: N }
// ════════════════════════════════════════════════════════════
function toggleTask(): void {
    // Placeholder – implement when you create a tasks table
    // $taskId = (int)($_POST['task_id'] ?? 0);
    // UPDATE tasks SET done = 1-done WHERE id = :task_id AND user_id = :user_id
    jsonOk(['message' => 'Task toggled (stub).']);
}