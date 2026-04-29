<?php

namespace App\DataFixtures;

use App\Entity\Equip;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class EquipFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $comodins = [
            ['nom' => '1r Grup A', 'grup' => 'SF'],
            ['nom' => '2n Grup B', 'grup' => 'SF'],
            ['nom' => '1r Grup B', 'grup' => 'SF'],
            ['nom' => '2n Grup A', 'grup' => 'SF'],
            ['nom' => 'Guanyador SF1', 'grup' => 'F'],
            ['nom' => 'Guanyador SF2', 'grup' => 'F'],
        ];

        foreach ($comodins as $c) {
            $equip = new Equip();
            $equip->setNom($c['nom']);
            $equip->setGrup($c['grup']);
            $equip->setPunts(0);
            $equip->setGolsfavor(0);
            $equip->setGolsContra(0);
            $equip->setColor('#cccccc');

            $manager->persist($equip);
        }

        $manager->flush();
    }
}
