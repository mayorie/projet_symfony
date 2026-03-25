<?php

namespace App\Controller\Api\v1;

use App\Entity\Party;
use App\Entity\Skill;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class PartysApiController extends AbstractController
{
    public function list(EntityManagerInterface $em): JsonResponse
    {
        $partys = $em->getRepository(Party::class)->findAll();

        // Transformer chaque entité en tableau avec les champs souhaités
        $data = array_map(fn($partys) => [
            'id' => $partys->getId(),
            'name' => $partys->getName(),
            'description' => $partys->getDescription(),
            'maxSize' => $partys->getMaxSize(),
        ], $partys);

        return new JsonResponse($data);
    }
}
