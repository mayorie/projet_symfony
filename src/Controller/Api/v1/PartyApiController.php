<?php

namespace App\Controller\Api\v1;

use App\Entity\Party;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class PartyApiController extends AbstractController
{
    public function get(EntityManagerInterface $em, int $id): JsonResponse
    {
        $party = $em->getRepository(Party::class)->find($id);

        if (!$party) {
            return new JsonResponse(['error' => 'Class not found'], 404);
        }

        $characters = array_map(fn($characters) => [
            'id' => $characters->getId(),
            'name' => $characters->getName(),
            'description' => $characters->getDescription(),
            'level' => $characters->getLevel(),
        ], $party->getSkills()->toArray());

        $data = [
            'id' => $party->getId(),
            'name' => $party->getName(),
            'description' => $party->getDescription(),
            'maxSize' => $party->getMaxSize(),
            'skills' => $characters,
        ];

        return new JsonResponse($data);
    }
}
