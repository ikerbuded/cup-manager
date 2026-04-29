<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\EquipRepository;
use App\Repository\PartitRepository;

class TorneigController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(EquipRepository $equipRepo, PartitRepository $partitRepo): Response
    {
        // Funció per ordenar: Punts DESC, després Diferència de Gols DESC
        $sortLogic = function ($a, $b) {
            if ($a->getPunts() === $b->getPunts()) {
                $difA = $a->getGolsfavor() - $a->getGolsContra();
                $difB = $b->getGolsfavor() - $b->getGolsContra();
                return $difB <=> $difA;
            }
            return $b->getPunts() <=> $a->getPunts();
        };

        $equipsA = $equipRepo->findBy(['grup' => 'A']);
        $equipsB = $equipRepo->findBy(['grup' => 'B']);

        usort($equipsA, $sortLogic);
        usort($equipsB, $sortLogic);

        return $this->render('torneig/index.html.twig', [
            'equipsA' => $equipsA,
            'equipsB' => $equipsB,
            'partits' => $partitRepo->findBy([], ['dataPartit' => 'ASC']),
        ]);
    }

    #[Route('/fase-final', name: 'app_torneig_fase_final')]
    public function faseFinal(PartitRepository $partitRepository): Response
    {
        $semis = $partitRepository->findBy(['grup' => 'SF'], ['dataPartit' => 'ASC']);
        $final = $partitRepository->findOneBy(['grup' => 'F']);

        return $this->render('torneig/fase_final.html.twig', [
            'semis' => $semis,
            'final' => $final,
        ]);
    }
}
