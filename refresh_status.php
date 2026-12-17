<?php
header('Content-Type: application/json');
$mode = $_GET['mode'] ?? 'week';
if (!in_array($mode, ['week', 'month', 'year'], true)) {
    $mode = 'week';
}

$runningFile = __DIR__ . "/refresh_{$mode}.running";
// Fallback для совместимости со старым именем
if ($mode === 'week' && !file_exists($runningFile) && file_exists(__DIR__ . '/current_week_refresh.running')) {
    $runningFile = __DIR__ . '/current_week_refresh.running';
}

echo json_encode(['running' => file_exists($runningFile)]);