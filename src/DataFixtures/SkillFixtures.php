<?php
// src/DataFixtures/SkillFixtures.php
namespace App\DataFixtures;

use App\Entity\Skill;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class SkillFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $skills = [
            ['Acrobaties', 'DEX'],
            ['Arcanes', 'INT'],
            ['Athlétisme', 'STR'],
            ['Discrétion', 'DEX'],
            ['Dressage', 'WIS'],
            ['Escamotage', 'DEX'],
            ['Histoire', 'INT'],
            ['Intimidation', 'CHA'],
            ['Investigation', 'INT'],
            ['Médecine', 'WIS'],
            ['Nature', 'INT'],
            ['Perception', 'WIS'],
            ['Perspicacité', 'WIS'],
            ['Persuasion', 'CHA'],
            ['Religion', 'INT'],
            ['Représentation', 'CHA'],
            ['Survie', 'WIS'],
            ['Tromperie', 'CHA'],
        ];

        foreach ($skills as $index => [$name, $ability]) {
            $skill = new Skill();
            $skill->setName($name);
            $skill->setAbility($ability);
            $manager->persist($skill);

            $this->addReference('skill_' . $index, $skill);
        }

        $manager->flush();
    }
}
