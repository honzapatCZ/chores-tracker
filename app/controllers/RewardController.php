<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Models\Reward;
use App\Repositories\RewardRepository;
use App\Repositories\UserRepository;

/**
 * Reward Controller - manages reward operations
 * 
 * Handles reward listing, creation, editing, deletion, and claiming.
 * Uses Dependency Injection for repositories.
 * 
 * @package App\Controllers
 * @version 1.0
 */
class RewardController extends Controller
{
    private RewardRepository $rewardRepository;
    private UserRepository $userRepository;

    /**
     * Constructor with dependency injection.
     * 
     * @param RewardRepository $rewardRepository Repository for reward operations
     * @param UserRepository $userRepository Repository for user operations
     */
    public function __construct(
        RewardRepository $rewardRepository,
        UserRepository $userRepository
    ) {
        parent::__construct();
        $this->rewardRepository = $rewardRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * Zobrazí seznam dostupných odměn.
     */
    public function list()
    {
        $this->requireAuth();

        $rewards = $this->rewardRepository->getAll(['is_active' => true]);

        View::render('rewards/list', [
            'title' => 'Dostupné odměny',
            'rewards' => $rewards
        ]);
    }

    /**
     * Zobrazí detail odměny.
     */
    public function show($params)
    {
        $this->requireAuth();

        $rewardId = $params['id'];
        $reward = $this->rewardRepository->find($rewardId);

        if (!$reward) {
            View::addFlashMessage('danger', 'Odměna nenalezena.');
            header('Location: /rewards');
            exit;
        }

        View::render('rewards/show', [
            'title' => $reward->title,
            'reward' => $reward
        ]);
    }

    /**
     * Umožní uživateli si koupit odměnu.
     */
    public function claim($params)
    {
        $this->requireAuth();

        if (!$this->validateCsrfToken()) {
            View::addFlashMessage('danger', 'Neplatný CSRF token.');
            header('Location: /rewards');
            exit;
        }

        $userId = $_SESSION['user_id'];
        $rewardId = $params['id'];
        $reward = $this->rewardRepository->find($rewardId);

        if (!$reward || !$reward->isActive()) {
            View::addFlashMessage('danger', 'Odměna není dostupná.');
            header('Location: /rewards');
            exit;
        }

        // Check points
        $user = $this->userRepository->find($userId);

        if ($user->points < $reward->cost_points) {
            View::addFlashMessage('danger', 'Nemáte dostatek bodů na tuto odměnu.');
            header('Location: /rewards');
            exit;
        }

        // Perform transaction - deduct points
        $this->userRepository->beginTransaction();
        
        try {
            // Deduct points
            $newPoints = $user->points - $reward->cost_points;
            $user->setPoints($newPoints);
            $this->userRepository->update($user);
            
            // Update session user points
            $_SESSION['user']['points'] = $newPoints;
            
            $this->userRepository->commit();
            View::addFlashMessage('success', 'Úspěšně jste si koupili odměnu: ' . $reward->title);
        } catch (\Exception $e) {
            $this->userRepository->rollback();
            View::addFlashMessage('danger', 'Nastala chyba při uplatňování odměny: ' . $e->getMessage());
        }

        header('Location: /rewards');
        exit;
    }

    /**
     * Zobrazí formulář pro vytvoření odměny (admin/manager).
     */
    public function create()
    {
        $this->requireRole('manager');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken()) {
                View::addFlashMessage('danger', 'Neplatný CSRF token.');
                header('Location: /rewards/create');
                exit;
            }

            $data = [
                'title' => $this->sanitize($_POST['title'] ?? ''),
                'description' => $this->sanitize($_POST['description'] ?? ''),
                'cost_points' => intval($_POST['cost_points'] ?? 0),
                'created_by' => $_SESSION['user_id']
            ];

            // validation
            if (empty($data['title'])) {
                View::addFlashMessage('danger', 'Název odměny je povinný.');
                header('Location: /rewards/create');
                exit;
            }

            if ($data['cost_points'] <= 0) {
                View::addFlashMessage('danger', 'Cena odměny musí být větší než 0.');
                header('Location: /rewards/create');
                exit;
            }

            $reward = new Reward($data);
            $this->rewardRepository->create($reward);

            View::addFlashMessage('success', 'Odměna byla vytvořena.');
            header('Location: /rewards');
            exit;
        }

        View::render('rewards/create', [
            'title' => 'Vytvořit odměnu'
        ]);
    }

    /**
     * Zobrazí formulář pro úpravu odměny (admin/manager).
     */
    public function edit($params)
    {
        $this->requireRole('manager');

        $rewardId = $params['id'];
        $reward = $this->rewardRepository->find($rewardId);

        if (!$reward) {
            View::addFlashMessage('danger', 'Odměna nenalezena.');
            header('Location: /rewards');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken()) {
                View::addFlashMessage('danger', 'Neplatný CSRF token.');
                header('Location: /rewards/' . $rewardId . '/edit');
                exit;
            }

            $data = [
                'title' => $this->sanitize($_POST['title'] ?? ''),
                'description' => $this->sanitize($_POST['description'] ?? ''),
                'cost_points' => intval($_POST['cost_points'] ?? 0)
            ];

            // validation
            if (empty($data['title'])) {
                View::addFlashMessage('danger', 'Název odměny je povinný.');
                header('Location: /rewards/' . $rewardId . '/edit');
                exit;
            }

            if ($data['cost_points'] <= 0) {
                View::addFlashMessage('danger', 'Cena odměny musí být větší než 0.');
                header('Location: /rewards/' . $rewardId . '/edit');
                exit;
            }

            $reward->setTitle($data['title']);
            $reward->setDescription($data['description']);
            $reward->setCostPoints($data['cost_points']);
            $this->rewardRepository->update($reward);

            View::addFlashMessage('success', 'Odměna byla aktualizována.');
            header('Location: /rewards');
            exit;
        }

        View::render('rewards/edit', [
            'title' => 'Upravit odměnu',
            'reward' => $reward
        ]);
    }

    /**
     * Aktivuje odměnu (admin/manager).
     */
    public function activate($params)
    {
        $this->requireRole('manager');

        if (!$this->validateCsrfToken()) {
            View::addFlashMessage('danger', 'Neplatný CSRF token.');
            header('Location: /rewards');
            exit;
        }

        $rewardId = $params['id'];
        $reward = $this->rewardRepository->find($rewardId);
        
        if (!$reward) {
            View::addFlashMessage('danger', 'Odměna nenalezena.');
            header('Location: /rewards');
            exit;
        }
        
        // Business logika pro aktivaci
        $reward->activate();
        $this->rewardRepository->update($reward);

        View::addFlashMessage('success', 'Odměna byla aktivována.');
        header('Location: /rewards');
        exit;
    }

    /**
     * Smaže/deaktivuje odměnu (admin/manager).
     */
    public function delete($params)
    {
        $this->requireRole('manager');

        if (!$this->validateCsrfToken()) {
            View::addFlashMessage('danger', 'Neplatný CSRF token.');
            header('Location: /rewards');
            exit;
        }

        $rewardId = $params['id'];
        $reward = $this->rewardRepository->find($rewardId);
        
        if (!$reward) {
            View::addFlashMessage('danger', 'Odměna nenalezena.');
            header('Location: /rewards');
            exit;
        }
        
        // Business logika pro deaktivaci
        $reward->deactivate();
        $this->rewardRepository->update($reward);

        View::addFlashMessage('success', 'Odměna byla deaktivována.');
        header('Location: /rewards');
        exit;
    }
}