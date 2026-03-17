<?php

namespace App\Controller;

use App\Entity\Idea;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\IdeaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class IdeaController extends AbstractController
{
    #[Route('/api/ideas', name: 'api_get_ideas', methods: ['GET'])]
    public function getIdeas(IdeaRepository $ideaRepository): JsonResponse
    {
        $ideas = $ideaRepository->findAll();
        $data = [];
        foreach ($ideas as $idea) {
            $data[] = [
                'id' => $idea->getId(),
                'title' => $idea->getTitle(),
                'description' => $idea->getDescription(),
                'status' => $idea->getStatus(),
            ];
        }
        return $this->json($data);
    }

    #[Route('/api/ideas', name: 'api_create_idea', methods: ['POST'])]
    public function createIdea(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (empty($data['title'])) {
            return $this->json(['error' => 'Title is required'], 400);
        }

        $idea = new Idea();
        $idea->setTitle($data['title']);
        $idea->setDescription($data['description'] ?? '');
        $idea->setStatus('To Do');

        $entityManager->persist($idea);
        $entityManager->flush();

        return $this->json([
            'message' => 'Idea created successfully!',
            'id' => $idea->getId()
        ], 201);
    }
}
