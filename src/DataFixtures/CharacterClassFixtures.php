<?php
// src/DataFixtures/CharacterClassFixtures.php
namespace App\DataFixtures;

use App\Entity\CharacterClass;
use App\Entity\Skill;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class CharacterClassFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // récupérer les compétences existantes depuis la base
        $repo = $manager->getRepository(Skill::class);

        $skills = [
            'Acrobaties' => $repo->findOneBy(['name' => 'Acrobaties']),
            'Arcanes' => $repo->findOneBy(['name' => 'Arcanes']),
            'Athlétisme' => $repo->findOneBy(['name' => 'Athlétisme']),
            'Discrétion' => $repo->findOneBy(['name' => 'Discrétion']),
            'Dressage' => $repo->findOneBy(['name' => 'Dressage']),
            'Escamotage' => $repo->findOneBy(['name' => 'Escamotage']),
            'Histoire' => $repo->findOneBy(['name' => 'Histoire']),
            'Intimidation' => $repo->findOneBy(['name' => 'Intimidation']),
            'Investigation' => $repo->findOneBy(['name' => 'Investigation']),
            'Médecine' => $repo->findOneBy(['name' => 'Médecine']),
            'Nature' => $repo->findOneBy(['name' => 'Nature']),
            'Perception' => $repo->findOneBy(['name' => 'Perception']),
            'Perspicacité' => $repo->findOneBy(['name' => 'Perspicacité']),
            'Persuasion' => $repo->findOneBy(['name' => 'Persuasion']),
            'Religion' => $repo->findOneBy(['name' => 'Religion']),
            'Représentation' => $repo->findOneBy(['name' => 'Représentation']),
            'Survie' => $repo->findOneBy(['name' => 'Survie']),
            'Tromperie' => $repo->findOneBy(['name' => 'Tromperie']),
        ];

        $classes = [
            ['Barbare', 12, 'Guerrier sauvage animé par une rage dévastatrice.', ['Athlétisme', 'Intimidation', 'Survie']],
            ['Barde', 8, 'Artiste et conteur dont la musique possède un pouvoir magique.', ['Persuasion', 'Représentation', 'Histoire']],
            ['Clerc', 8, 'Serviteur divin canalisant la puissance de sa divinité.', ['Médecine', 'Religion', 'Persuasion']],
            ['Druide', 8, 'Gardien de la nature capable de se métamorphoser.', ['Nature', 'Survie', 'Médecine']],
            ['Guerrier', 10, 'Maître des armes et des tactiques de combat.', ['Athlétisme', 'Intimidation', 'Acrobaties']],
            ['Mage', 6, 'Érudit de l\'arcane maîtrisant de puissants sortilèges.', ['Arcanes', 'Histoire', 'Investigation']],
            ['Paladin', 10, 'Chevalier sacré combinant prouesse martiale et magie divine.', ['Athlétisme', 'Persuasion', 'Religion']],
            ['Ranger', 10, 'Chasseur et pisteur expert des terres sauvages.', ['Nature', 'Perception', 'Survie']],
            ['Sorcier', 6, 'Lanceur de sorts dont le pouvoir est inné et instinctif.', ['Arcanes', 'Persuasion']],
            ['Voleur', 8, 'Spécialiste de la discrétion, du crochetage et des attaques sournoises.', ['Discrétion', 'Escamotage', 'Tromperie']],
        ];

        foreach ($classes as [$name, $healthDice, $description, $skillNames]) {
            $characterClass = new CharacterClass();
            $characterClass->setName($name);
            $characterClass->setHealthDice($healthDice);
            $characterClass->setDescription($description);

            // associer les compétences correctes
            foreach ($skillNames as $skillName) {
                if (isset($skills[$skillName])) {
                    $characterClass->addSkill($skills[$skillName]);
                }
            }

            $manager->persist($characterClass);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        // SkillFixtures doit être chargé avant
        return [SkillFixtures::class];
    }
}
