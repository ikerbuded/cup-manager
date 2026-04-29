<?php

namespace App\Controller\Admin;

use App\Repository\ActivitatLogRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/logs')]
class LogController extends AbstractController
{
    #[Route('/', name: 'app_admin_log_index')]
    public function index(ActivitatLogRepository $logRepo): Response
    {
        return $this->render('admin/log/index.html.twig', [
            'logs' => $logRepo->findBy([], ['data' => 'DESC']),
        ]);
    }
}
