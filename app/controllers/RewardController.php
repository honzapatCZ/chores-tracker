<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Core\Auth;
use App\Repositories\RewardRepository;
use App\Repositories\UserRepository;

/**
 * Controller pro správu odměn.
 */
class RewardController extends Controller
{
    private $rewardRepository;
    private $userRepository;

    public function __construct()
    {
        $this->rewardRepository = new RewardRepository();
        $this->userRepository = new UserRepository();
    }

    /**
     * Redirects to a given URL.
     */
    protected function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }

    /**
     * Zobrazí seznam dostupných odměn.
     */
    public function list()
    {
        $this->requireAuth();

        $rewards = $this->rewardRepository->getActive();

        View::render('rewards/list', [
            'title' => 'Dostupné odměny',
            'rewards' => $rewards
        ]);
    }

    /**
     * Zobrazí detail odměny.
     */
    public function show($id)
    {
        $this->requireAuth();

        $reward = $this->rewardRepository->find($id);

        if (!$reward) {
            $this->redirect('/rewards');
        }

        View::render('rewards/show', [
            'title' => $reward['title'],
            'reward' => $reward
        ]);
    }

    /**
     * Umožní uživateli si koupit odměnu.
     */
    public function claim($id)
    {
        $this->requireAuth();

        $userId = $_SESSION['user_id'];
        $reward = $this->rewardRepository->find($id);

        if (!$reward || !$reward['is_active']) {
            $_SESSION['error'] = 'Odměna není dostupná.';
            $this->redirect('/rewards');
        }

        // Zkontrolujeme body
        $user = $this->userRepository->find($userId);

        if ($user['points'] < $reward['cost_points']) {
            $_SESSION['error'] = 'Nemáte dostatek bodů na tuto odměnu.';
            $this->redirect('/rewards');
        }

        // Proveďeme transakci - odečteme body a zaznamenáme odměnu
        $this->db->beginTransaction();
        
        try {
            // Odečteme body
            $this->userRepository->update($userId, ['points' => $user['points'] - $reward['cost_points']]);
            
            // Zaznamenáme odměnu jako "použitou" (můžeme přidat tabulku reward_claims)
            // Prozatím jen přidáme do session nebo log
            $_SESSION['success'] = 'Úspěšně jste si koupili odměnu: ' . $reward['title'];
            
            $this->db->commit();
        } catch (\Exception $e) {
            $this->db->rollback();
            $_SESSION['error'] = 'Nastala chyba při uplatňování odměny.';
        }

        $this->redirect('/rewards');
    }

    /**
     * Zobrazí formulář pro vytvoření odměny (admin/manager).
     */
    public function create()
    {
        $this->requireRole('manager');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title' => $this->sanitize($_POST['title']),
                'description' => $this->sanitize($_POST['description']),
                'cost_points' => (int)$_POST['cost_points'],
                'created_by' => $_SESSION['user_id']
            ];

            $this->rewardRepository->create($data);

            $_SESSION['success'] = 'Odměna byla vytvořena.';
            $this->redirect('/rewards');
        }

        View::render('rewards/create', [
            'title' => 'Vytvořit odměnu'
        ]);
    }

    /**
     * Zobrazí formulář pro úpravu odměny (admin/manager).
     */
    public function edit($id)
    {
        $this->requireRole('manager');

        $reward = $this->rewardRepository->find($id);

        if (!$reward) {
            $this->redirect('/rewards');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title' => $this->sanitize($_POST['title']),
                'description' => $this->sanitize($_POST['description']),
                'cost_points' => (int)$_POST['cost_points']
            ];

            $this->rewardRepository->update($id, $data);

            $_SESSION['success'] = 'Odměna byla aktualizována.';
            $this->redirect('/rewards');
        }

        View::render('rewards/edit', [
            'title' => 'Upravit odměnu',
            'reward' => $reward
        ]);
    }

    /**
     * Smaže/deaktivuje odměnu (admin/manager).
     */
    public function delete($id)
    {
        $this->requireRole('manager');

        $this->rewardRepository->deactivate($id);

        $_SESSION['success'] = 'Odměna byla deaktivována.';
        $this->redirect('/rewards');
    }
}