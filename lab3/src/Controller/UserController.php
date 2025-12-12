<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use App\Service\UserService;
use App\Service\RequestCheckerService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/users')]
class UserController extends AbstractController
{
    public function __construct(
        private UserService $userService,
        private UserRepository $userRepo,
        private RequestCheckerService $checker
    ) {}

    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return $this->json($this->userRepo->findAll());
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $user = $this->userRepo->find($id);

        if (!$user) {
            return $this->json(['error' => 'User not found'], 404);
        }

        return $this->json($user);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $req): JsonResponse
    {
        $data = json_decode($req->getContent(), true);

        // Required fields check (DONE via RequestCheckerService)
        $this->checker->checkRequired($data, ['username', 'email', 'password']);

        // Create user through service
        $user = $this->userService->create($data);

        return $this->json($user, 201);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $req): JsonResponse
    {
        $user = $this->userRepo->find($id);

        if (!$user) {
            return $this->json(['error' => 'User not found'], 404);
        }

        $data = json_decode($req->getContent(), true);

        $updated = $this->userService->update($user, $data);

        return $this->json($updated);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $user = $this->userRepo->find($id);

        if (!$user) {
            return $this->json(['error' => 'User not found'], 404);
        }

        $this->userService->deleteUser($user);
        // (ми зараз це додамо в UserService — це 3 строки коду)

        return $this->json(['status' => 'success']);
    }
}
