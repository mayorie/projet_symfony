<?php

namespace App\Controller\Api\v1;

use App\Entity\CharacterClass;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class CharacterApiController extends AbstractController
{
    public function get(EntityManagerInterface $em, int $id): JsonResponse
    {
        $character = $em->getRepository(CharacterClass::class)->find($id);

        if (!$character) {
            return new JsonResponse(['error' => 'Class not found'], 404);
        }

        $User = array_map(fn($User) => [
            'id' => $User->getId(),
            'email' => $User->getEmail(),
            'username' => $User->getUsername(),
        ], $character->getSkills()->toArray());

        $Race = array_map(fn($Race) => [
            'id' => $Race->getId(),
            'name' => $Race->getName(),
            'description' => $Race->getDescription(),
        ], $character->getSkills()->toArray());

        $CharacterClass = array_map(fn($CharacterClass) => [
            'id' => $CharacterClass->getId(),
            'name' => $CharacterClass->getName(),
            'description' => $CharacterClass->getDescription(),
            'healthDice' => $CharacterClass->getHealthDice(),
        ], $character->getSkills()->toArray());

        $data = [
            'id' => $character->getId(),
            'name' => $character->getName(),
            'level' => $character->getLevel(),
            'strength' => $character->getStrength(),
            'dexterity' => $character->getDexterity(),
            'constitution' => $character->getConstitution(),
            'intelligence' => $character->getIntelligence(),
            'wisdom' => $character->getWisdom(),
            'charisma' => $character->getCharisma(),
            'health' => $character->getHealth(),
            'image' => $character->getImage(),
            'user' => $User,
        ];

        return new JsonResponse($data);
    }
}
