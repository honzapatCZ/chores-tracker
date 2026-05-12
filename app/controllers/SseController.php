<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Repositories\UserRepository;

/**
 * SSE Controller - handles Server-Sent Events
 * 
 * Provides real-time updates for leaderboard and other features.
 * Uses Dependency Injection for repositories.
 * 
 * @package App\Controllers
 * @version 1.0
 */
class SseController extends Controller
{
    private UserRepository $userRepository;

    /**
     * Constructor with dependency injection.
     * 
     * @param UserRepository $userRepository Repository for user operations
     */
    public function __construct(UserRepository $userRepository)
    {
        parent::__construct();
        $this->userRepository = $userRepository;
    }

    public function stream()
    {
        // Set headers for SSE
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');
        header('X-Accel-Buffering: no'); // For Nginx

        // Check session
        session_write_close();

        // Public access allowed for leaderboard
        $lastHash = '';
        $counter = 0;

        while (true) {
            if (connection_aborted()) {
                break;
            }

            // Poll for leaderboard updates
            $currentLeaderboard = $this->userRepository->getLeaderboard(50);
            $currentLeaderboardArray = array_map(function($user) {
                return $user->toArray();
            }, $currentLeaderboard);
            $currentHash = md5(json_encode($currentLeaderboardArray));

            // Check if data changed
            if ($lastHash !== $currentHash) {
                $lastHash = $currentHash;

                echo "event: leaderboard_update\n";
                echo "data: " . json_encode($currentLeaderboardArray) . "\n\n";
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