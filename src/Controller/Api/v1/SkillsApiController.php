<?php

namespace App\Controller\Api\v1;

use App\Entity\Skill;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class SkillsApiController extends AbstractController
{
    public function list(EntityManagerInterface $em): JsonResponse
    {
        $skills = $em->getRepository(Skill::class)->findAll();

        // Transformer chaque entité en tableau avec les champs souhaités
        $data = array_map(fn($skills) => [
            'id' => $skills->getId(),
            'name' => $skills->getName(),
            'ability' => $skills->getAbility(),
        ], $skills);

        return new JsonResponse($data);
    }
}
