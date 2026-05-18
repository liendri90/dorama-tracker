<?php

declare(strict_types=1);

namespace DoramaTracker\Controllers;

use DoramaTracker\Core\Controller;
use DoramaTracker\Core\Logger;
use DoramaTracker\Repositories\DramaRepository;
use DoramaTracker\Repositories\UserDramaRepository;
use DoramaTracker\Core\Attributes\Route;
use DoramaTracker\Enums\UserRole;

class HomeController extends Controller
{
    private readonly DramaRepository $dramaRepository;

    private readonly UserDramaRepository $userDramaRepository;

    public function __construct()
    {
        parent::__construct();
        $this->dramaRepository = new DramaRepository();
        $this->userDramaRepository = new UserDramaRepository();
    }

    #[Route('/')]
    #[Route('/dashboard')]
    public function index(array $params): string
    {
        try {
            if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
                if ($_SESSION['role'] === UserRole::ADMIN->value) {
                    Logger::debug("Redirecting admin to admin panel", ['user' => $_SESSION['username']]);
                    header('Location: /admin');
                    exit;
                }

                $stats = $this->userDramaRepository->getUserStats($_SESSION['user_id']);
                $recentlyAdded = $this->userDramaRepository->getRecentlyAdded($_SESSION['user_id']);

                return $this->render('home/dashboard', [
                    'user' => $this->currentUser,
                    'stats' => $stats,
                    'recentlyAdded' => $recentlyAdded
                ]);
            }

            $result = $this->dramaRepository->getAll(1, 12);
            $dramas = [];
            foreach ($result['data'] as $drama) {
                $dramaData = $drama->toArray();
                $dramaData['poster_url'] = $dramaData['poster'] ?? '/images/default-poster.jpg';
                $dramas[] = $dramaData;
            }

            $countries = $this->dramaRepository->getCountries();

            return $this->render('catalog/index', [
                'dramas' => $dramas,
                'countries' => $countries,
                'search' => $_GET['search'] ?? '',
                'selectedCountry' => $_GET['country'] ?? ''
            ]);
        } catch (\Exception $exception) {
            Logger::error("Home page error", ['error' => $exception->getMessage()]);
            throw $exception;
        }
    }
}
