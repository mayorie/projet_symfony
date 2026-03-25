<?php

namespace App\Controller\Api\v1;

use App\Entity\CharacterClass;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class ClassesApiController extends AbstractController
{
    public function list(EntityManagerInterface $em): JsonResponse
    {
        $classes = $em->getRepository(CharacterClass::class)->findAll();

        // Transformer chaque entité en tableau avec les champs souhaités
        $data = array_map(fn($classes) => [
            'id' => $classes->getId(),
            'name' => $classes->getName(),
            'description' => $classes->getDescription(),
            'healthDice' => $classes->getHealthDice(),
        ], $classes);

        return new JsonResponse($data);
    }
}
