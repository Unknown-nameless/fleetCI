<?php

namespace App\Controller\Dashboard;

use App\Controller\BaseController;
use App\Service\Dashboard\DashboardService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/dashboard')]
final class DashboardController extends BaseController
{
    public function __construct(
        private readonly DashboardService $dashboardService
    ) {
    }

    #[Route('', name: 'app_dashboard', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('dashboard/index.html.twig', [
            'statistics' => $this->dashboardService->getStatistics(),
        ]);
    }
}
