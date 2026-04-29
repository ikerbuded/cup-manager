<?php

namespace App\Controller\Admin;

use App\Entity\Partit;
use App\Form\PartitType;
use App\Repository\PartitRepository;
use App\Repository\EquipRepository;
use App\Service\LogService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/partit')]
class PartitController extends AbstractController
{
    #[Route('/', name: 'app_admin_partit_index')]
    public function index(
        PartitRepository $partitRepo,
        EquipRepository $equipRepo,
        LogService $logService,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $grup = $request->query->get('grup');

        if ($grup && in_array($grup, ['A', 'B', 'SF', 'F'])) {
            $partits = $partitRepo->createQueryBuilder('p')
                ->join('p.local', 'e')
                ->where('e.grup = :grup')
                ->setParameter('grup', $grup)
                ->orderBy('p.dataPartit', 'ASC')
                ->getQuery()
                ->getResult();
        } else {
            $partits = $partitRepo->findBy([], ['dataPartit' => 'ASC']);
        }

        // Lógica de actualización rápida de marcador desde el index
        if ($request->isMethod('POST') && $request->request->has('partit_id')) {
            $id = $request->request->get('partit_id');
            $partit = $partitRepo->find($id);

            if ($partit) {
                $golsLocalAntics = $partit->getGolsLocal() ?? 0;
                $golsVisitantAntics = $partit->getGolsVisitant() ?? 0;
                $estatAntic = $partit->getEstat();

                $golsL = max(0, (int)$request->request->get('golsLocal'));
                $golsV = max(0, (int)$request->request->get('golsVisitant'));
                $estatNou = $request->request->get('estat');

                if ($estatAntic === 'En joc' || $estatAntic === 'Finalitzat') {
                    $this->modificarPunts($partit, $golsLocalAntics, $golsVisitantAntics, 'restar');
                }

                $partit->setGolsLocal($golsL);
                $partit->setGolsVisitant($golsV);
                $partit->setEstat($estatNou);

                if ($estatNou === 'En joc' || $estatNou === 'Finalitzat') {
                    $this->modificarPunts($partit, $partit->getGolsLocal(), $partit->getGolsVisitant(), 'sumar');
                }

                $em->flush();
                $logService->registrar('Actualització Marcador', 'Partit', $partit->getId());
                $this->addFlash('success', 'Marcador i log actualitzats!');
            }
            return $this->redirectToRoute('app_admin_partit_index', ['grup' => $grup]);
        }

        return $this->render('admin/partit/index.html.twig', [
            'partits' => $partits,
            'equips_reals' => $equipRepo->findBy(['grup' => ['A', 'B']]),
            'equips_fase_final' => $equipRepo->findBy(['grup' => ['SF', 'F']]),
            'en_directe' => $partitRepo->count(['estat' => 'En joc']),
            'pendents' => $partitRepo->count(['estat' => 'Pendent']),
            'finalitzats' => $partitRepo->count(['estat' => 'Finalitzat']),
            'filtre_actual' => $grup
        ]);
    }

    #[Route('/nou', name: 'app_admin_partit_new', methods: ['POST'])]
    public function new(Request $request, EquipRepository $equipRepo, EntityManagerInterface $em, LogService $logService): Response
    {
        $localId = $request->request->get('local_id');
        $visitantId = $request->request->get('visitant_id');

        if ($localId === $visitantId) {
            $this->addFlash('error', 'Un equip no pot jugar contra si mateix.');
            return $this->redirectToRoute('app_admin_partit_index');
        }

        $partit = new Partit();
        $partit->setLocal($equipRepo->find($localId));
        $partit->setVisitant($equipRepo->find($visitantId));
        $partit->setGrup($request->request->get('grup'));
        $partit->setDataPartit(new \DateTimeImmutable($request->request->get('data_partit')));
        $partit->setEstat('Pendent');
        $partit->setGolsLocal(0);
        $partit->setGolsVisitant(0);

        $em->persist($partit);
        $em->flush();

        $logService->registrar('Creació', 'Partit', $partit->getId());

        $this->addFlash('success', 'Partit creat i registrat!');
        return $this->redirectToRoute('app_admin_partit_index');
    }

    #[Route('/{id}/eliminar', name: 'app_admin_partit_delete', methods: ['POST'])]
    public function delete(Request $request, Partit $partit, EntityManagerInterface $em, LogService $logService): Response
    {
        if ($this->isCsrfTokenValid('delete' . $partit->getId(), $request->request->get('_token'))) {
            $idEliminat = $partit->getId();
            if ($partit->getEstat() !== 'Pendent') {
                $this->modificarPunts($partit, $partit->getGolsLocal(), $partit->getGolsVisitant(), 'restar');
            }
            $em->remove($partit);
            $em->flush();

            $logService->registrar('Eliminació', 'Partit', $idEliminat);
            $this->addFlash('success', 'Partit eliminat del registre');
        }
        return $this->redirectToRoute('app_admin_partit_index');
    }

    private function modificarPunts(Partit $p, int $gL, int $gV, string $operacio): void
    {
        $local = $p->getLocal();
        $visitant = $p->getVisitant();

        $grupsValids = ['A', 'B'];
        if (!$local || !$visitant || !in_array($p->getGrup(), $grupsValids)) {
            return;
        }

        $mult = ($operacio === 'sumar') ? 1 : -1;

        $local->setPartitsJugats($local->getPartitsJugats() + (1 * $mult));
        $visitant->setPartitsJugats($visitant->getPartitsJugats() + (1 * $mult));

        $local->setGolsfavor($local->getGolsfavor() + ($gL * $mult));
        $local->setGolsContra($local->getGolsContra() + ($gV * $mult));

        $visitant->setGolsfavor($visitant->getGolsfavor() + ($gV * $mult));
        $visitant->setGolsContra($visitant->getGolsContra() + ($gL * $mult));

        if ($gL > $gV) {
            $local->setPunts($local->getPunts() + (3 * $mult));
        } elseif ($gL < $gV) {
            $visitant->setPunts($visitant->getPunts() + (3 * $mult));
        } else {
            $local->setPunts($local->getPunts() + (1 * $mult));
            $visitant->setPunts($visitant->getPunts() + (1 * $mult));
        }
    }
}
