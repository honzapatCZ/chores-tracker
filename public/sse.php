<?php
// Server-Sent Events endpoint
session_start();

// Check authentication
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: text/event-stream');
    header('Cache-Control: no-cache');
    echo "event: error\ndata: Not authenticated\n\n";
    flush();
    exit;
}

// Include configuration and autoload
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../vendor/autoload.php';

// Import classes
use App\Core\Database;

// Set headers for SSE
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('X-Accel-Buffering: no');

// Prevent session blocking
session_write_close();

$userId = $_SESSION['user_id'];
$lastId = $_SERVER['HTTP_LAST_EVENT_ID'] ?? 0;

// Database connection
$db = Database::getInstance();

$counter = 0;
while (true) {
    if (connection_aborted()) {
        break;
    }

    // Check for new notifications
    $notifications = $db->fetchAll("
        SELECT * FROM notifications
        WHERE user_id = ? 
        AND id > ?
        AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)
        ORDER BY created_at DESC
        LIMIT 5
    ", [$userId, $lastId]);

    foreach ($notifications as $notification) {
        $lastId = $notification['id'];
        
        $eventData = [
            'id' => $notification['id'],
            'type' => $notification['type'],
            'data' => [
                'title' => $notification['title'],
                'message' => $notification['message'],
                'created_at' => $notification['created_at']
            ]
        ];

        echo "id: {$notification['id']}\n";
        echo "event: notification\n";
        echo "data: " . json_encode($eventData) . "\n\n";
        flush();
    }

    // Keep-alive every 30 seconds
    $counter++;
    if ($counter % 6 == 0) {
        echo ": keep-alive\n\n";
        flush();
    }

    sleep(5);
}