<?php

namespace App\Controller\Api\v1;

use App\Entity\Race;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class RaceApiController extends AbstractController
{
    public function get(EntityManagerInterface $em, int $id): JsonResponse
    {
        $race = $em->getRepository(Race::class)->find($id);

        // Construire le tableau avec toutes les infos de la race
        $data = [
            'id' => $race->getId(),
            'name' => $race->getName(),
            'description' => $race->getDescription(),
            // ajouter ici d'autres propriétés si nécessaire
        ];

        return new JsonResponse($data);
    }
}
