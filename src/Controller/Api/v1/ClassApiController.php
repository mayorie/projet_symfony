<?php

namespace App\Controller\Api\v1;

use App\Entity\CharacterClass;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class ClassApiController extends AbstractController
{
    public function get(EntityManagerInterface $em, int $id): JsonResponse
    {
        $class = $em->getRepository(CharacterClass::class)->find($id);

        if (!$class) {
            return new JsonResponse(['error' => 'Class not found'], 404);
        }

        $skills = array_map(fn($skill) => [
            'id' => $skill->getId(),
            'name' => $skill->getName(),
        ], $class->getSkills()->toArray());

        $data = [
            'id' => $class->getId(),
            'name' => $class->getName(),
            'description' => $class->getDescription(),
            'healthDice' => $class->getHealthDice(),
            'skills' => $skills,
        ];

        return new JsonResponse($data);
    }
}
