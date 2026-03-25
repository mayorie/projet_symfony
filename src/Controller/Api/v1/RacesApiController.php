<?php

namespace App\Controller\Api\v1;

use App\Entity\Race;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class RacesApiController extends AbstractController
{
    public function list(EntityManagerInterface $em): JsonResponse
    {
        $races = $em->getRepository(Race::class)->findAll();
        $data = array_map(fn($race) => [
            'id' => $race->getId(),
            'name' => $race->getName()
        ], $races);

        return new JsonResponse($data);
    }
}
