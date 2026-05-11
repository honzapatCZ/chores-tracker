<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Repositories\ChoreRepository;
use App\Repositories\UserRepository;

class ApiController extends Controller
{
    private $choreRepository;
    private $userRepository;

    public function __construct()
    {
        parent::__construct();
        $this->choreRepository = new ChoreRepository();
        $this->userRepository = new UserRepository();
    }

    public function getChores()
    {
        $search = $this->sanitize($_GET['search'] ?? '');
        $category = $this->sanitize($_GET['category'] ?? '');
        $limit = min(intval($_GET['limit'] ?? 20), 100);
        $offset = intval($_GET['offset'] ?? 0);

        $filters = [
            'search' => $search,
            'limit' => $limit,
            'offset' => $offset
        ];

        if ($category) {
            $filters['category_id'] = $category;
        }

        $chores = $this->choreRepository->getAll($filters);
        $choresArray = array_map(function($chore) {
            return $chore->toArray();
        }, $chores);

        $this->jsonResponse([
            'success' => true,
            'data' => $choresArray,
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

        $chore = $this->choreRepository->find($choreId);

        if ($chore && !$chore->is_active) {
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
            'data' => $chore->toArray()
        ]);
    }

    public function getPublicStats()
    {
        $leaderboard = $this->userRepository->getLeaderboard(10);
        $leaderboardArray = array_map(function($user) {
            return $user->toArray();
        }, $leaderboard);

        // You could also add more aggregate stats here if needed,
        // but leaderboard is the main "public" stat requested.

        $this->jsonResponse([
            'success' => true,
            'data' => [
                'leaderboard' => $leaderboardArray
            ]
        ]);
    }

    public function notFound(){

        $this->jsonResponse([
            'success' => false,
            'error' => 'Not found'
        ], 404);
    }
}