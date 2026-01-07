<?php
namespace App\Controllers;

use App\Core\Controller;

class SseController extends Controller
{
    public function stream()
    {
        // Nastavení hlaviček pro SSE
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');
        header('X-Accel-Buffering: no'); // Pro Nginx

        // Kontrola session
        session_write_close();

        // Public access allowed for leaderboard
        $lastHash = '';
        $counter = 0;

        while (true) {
            if (connection_aborted()) {
                break;
            }

            // Poll for leaderboard updates
            $userModel = new \App\Models\User();
            $currentLeaderboard = $userModel->getLeaderboard(50);
            $currentHash = md5(json_encode($currentLeaderboard));

            // Check if data changed
            if ($lastHash !== $currentHash) {
                $lastHash = $currentHash;

                echo "event: leaderboard_update\n";
                echo "data: " . json_encode($currentLeaderboard) . "\n\n";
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
    }
}