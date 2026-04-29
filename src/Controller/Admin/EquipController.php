<?php

namespace App\Controller\Admin;

use App\Entity\Equip;
use App\Form\EquipType;
use App\Repository\EquipRepository;
use App\Service\LogService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/equip')]
class EquipController extends AbstractController
{
    #[Route('/nou', name: 'app_admin_equip_new')]
    public function new(Request $request, EntityManagerInterface $em, EquipRepository $equipRepo, LogService $logService): Response
    {
        $equip = new Equip();
        $form = $this->createForm(EquipType::class, $equip);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->handleFileUpload($form, $equip);

            $equip->setPunts(0);
            $equip->setGolsfavor(0);
            $equip->setGolsContra(0);
            $equip->setPartitsJugats(0);

            $em->persist($equip);
            $em->flush();

            $logService->registrar('Creació', 'Equip', $equip->getId());

            $this->addFlash('success', 'Equip creat correctament!');
            return $this->redirectToRoute('app_admin_equip_new');
        }

        return $this->render('admin/equip/new.html.twig', [
            'form' => $form->createView(),
            'equips' => $equipRepo->findAll(),
        ]);
    }

    #[Route('/{id}/editar', name: 'app_admin_equip_edit')]
    public function edit(Equip $equip, Request $request, EntityManagerInterface $em, LogService $logService): Response
    {
        $form = $this->createForm(EquipType::class, $equip);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->handleFileUpload($form, $equip);
            $em->flush();

            $logService->registrar('Edició', 'Equip', $equip->getId());

            $this->addFlash('success', 'Equip actualitzat!');
            return $this->redirectToRoute('app_admin_equip_new');
        }

        return $this->render('admin/equip/edit.html.twig', [
            'form' => $form->createView(),
            'equip' => $equip
        ]);
    }

    #[Route('/{id}/eliminar', name: 'app_admin_equip_delete', methods: ['POST'])]
    public function delete(Request $request, Equip $equip, EntityManagerInterface $em, LogService $logService): Response
    {
        if ($this->isCsrfTokenValid('delete' . $equip->getId(), $request->request->get('_token'))) {
            $idEliminat = $equip->getId();
            $em->remove($equip);
            $em->flush();

            $logService->registrar('Eliminació', 'Equip', $idEliminat);

            $this->addFlash('success', 'Equip eliminat correctament');
        }

        return $this->redirectToRoute('app_admin_equip_new');
    }

    private function handleFileUpload($form, Equip $equip)
    {
        $escutFile = $form->get('escut')->getData();
        if ($escutFile) {
            $newFilename = uniqid() . '.' . $escutFile->guessExtension();
            try {
                $escutFile->move($this->getParameter('escuts_directory'), $newFilename);
                $equip->setEscut($newFilename);
            } catch (FileException $e) {
                $this->addFlash('error', 'Error al pujar la imatge');
            }
        }
    }
}
