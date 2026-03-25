<?php

namespace App\Controller\Api\v1;

use App\Entity\Character;
use App\Entity\Skill;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class CharactersApiController extends AbstractController
{
    public function list(EntityManagerInterface $em): JsonResponse
    {
        $characters = $em->getRepository(Character::class)->findAll();

        // Transformer chaque entité en tableau avec les champs souhaités
        $data = array_map(fn($characters) => [
            'id' => $characters->getId(),
            'name' => $characters->getName(),
            'ability' => $characters->getAbility(),
        ], $characters);

        return new JsonResponse($data);
    }
}
