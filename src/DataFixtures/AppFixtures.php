<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Ici on ne fait rien vu que chaque fixture est dans son propre fichier
        // Les fixtures seront chargées automatiquement avec doctrine:fixtures:load
        $manager->flush();
    }
}
