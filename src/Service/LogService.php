<?php

namespace App\Service;

use App\Entity\ActivitatLog;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;

class LogService
{
    public function __construct(
        private EntityManagerInterface $em,
        private Security $security
    ) {}

    public function registrar(string $accio, string $taula, int $idEntitat): void
    {
        $user = $this->security->getUser();

        if (!$user instanceof User) {
            return;
        }

        $log = new ActivitatLog();
        $log->setAccio($accio);
        $log->setTaula($taula);
        $log->setIdentificadorId($idEntitat);
        $log->setData(new \DateTimeImmutable());
        $log->setUsuari($user);

        $this->em->persist($log);
        $this->em->flush();
    }
}
