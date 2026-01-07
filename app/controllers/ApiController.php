<?php
namespace App\Controllers;

use App\Core\Controller;

class ApiController extends Controller
{
    public function getChores()
    {
        $search = $this->sanitize($_GET['search'] ?? '');
        $category = $this->sanitize($_GET['category'] ?? '');
        $limit = min(intval($_GET['limit'] ?? 20), 100);
        $offset = intval($_GET['offset'] ?? 0);

        $choreModel = new \App\Models\Chore();
        $chores = $choreModel->getAll([
            'search' => $search,
            'category' => $category,
            'limit' => $limit,
            'offset' => $offset
        ]);

        $this->jsonResponse([
            'success' => true,
            'data' => $chores,
            'meta' => [
                'total' => count($chores),
                'limit' => $limit,
                'offset' => $offset
            ]
        ]);
    }

    public function getChore($params)
    {
        $choreId = $params['id'];

        $choreModel = new \App\Models\Chore();
        $chore = $choreModel->find($choreId);

        if ($chore && !$chore['is_active']) {
            $chore = false;
        }

        if (!$chore) {
            $this->jsonResponse([
                'success' => false,
                'error' => 'Chore not found'
            ], 404);
            return;
        }

        $this->jsonResponse([
            'success' => true,
            'data' => $chore
        ]);
    }

    public function getUserStats($params)
    {
        $userId = $params['id'];

        $userModel = new \App\Models\User();
        $user = $userModel->find($userId);

        if (!$user || !$user['is_active']) {
            $user = false;
        }

        if (!$user) {
            $this->jsonResponse([
                'success' => false,
                'error' => 'User not found'
            ], 404);
            return;
        }

        $stats = $userModel->getProfileStats($userId);





        $this->jsonResponse([
            'success' => true,
            'data' => [
                'user' => $user,
                'stats' => $stats
            ]
        ]);
    }



    public function getPublicStats()
    {
        $userModel = new \App\Models\User();
        $leaderboard = $userModel->getLeaderboard(10);

        // You could also add more aggregate stats here if needed,
        // but leaderboard is the main "public" stat requested.

        $this->jsonResponse([
            'success' => true,
            'data' => [
                'leaderboard' => $leaderboard
            ]
        ]);
    }
}