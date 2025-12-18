<?php

namespace App\Controller;

use App\Entity\GroupEntity;
use App\Repository\GroupEntityRepository;
use App\Service\GroupEntityService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/groups')]
class GroupEntityController extends AbstractController
{
    public function __construct(
        private GroupEntityService $service,
        private GroupEntityRepository $repo
    ) {}

    #[Route('', methods: ['GET'])]
    public function index(Request $request): Response
    {
        $filters = $request->query->all();

        $result = $this->repo->getAllByFilter($filters);

        return $this->json([
            'status' => 'success',
            'data' => $result['items'],
            'pagination' => $result['pagination']
        ]);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $req): Response
    {
        $data = json_decode($req->getContent(), true);

        $group = $this->service->create(
            $data['name'],
            $data['description'] ?? null,
            $this->getUser()
        );

        return $this->json([
            'status' => 'success',
            'data' => $group
        ], 201);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(GroupEntity $group): Response
    {
        return $this->json([
            'status' => 'success',
            'data' => $group
        ]);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(GroupEntity $group): Response
    {
        $this->service->delete($group);

        return $this->json(['status' => 'success']);
    }
}
