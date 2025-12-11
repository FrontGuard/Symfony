<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use App\Service\UserService;
use App\Validator\UserValidator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/users')]
class UserController extends AbstractController
{
    public function __construct(
        private UserService $userService,
        private UserRepository $userRepo,
        private UserValidator $validator
    ) {}

    #[Route('', methods: ['GET'])]
    public function index(): Response
    {
        return $this->json([
            'status' => 'success',
            'data' => $this->userRepo->findAll()
        ]);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(User $user): Response
    {
        return $this->json([
            'status' => 'success',
            'data' => $user
        ]);
    }

    #[Route('/create', methods: ['POST'])]
    public function create(Request $req): Response
    {
        $data = json_decode($req->getContent(), true);

        if (!is_array($data)) {
            return $this->json(['errors' => ['Invalid JSON']], 400);
        }

        // VALIDATION
        $errors = $this->validator->validateCreate($data);
        if ($errors) {
            return $this->json(['status' => 'error', 'errors' => $errors], 400);
        }

        $user = $this->userService->createUser(
            $data['email'],
            $data['password'],
            $data['fullName'] ?? null
        );

        return $this->json(['status' => 'success', 'data' => $user], 201);
    }

    #[Route('/{id}/update', methods: ['PUT'])]
    public function update(Request $req, User $user): Response
    {
        $data = json_decode($req->getContent(), true);

        // VALIDATION
        $errors = $this->validator->validateUpdate($data);
        if ($errors) {
            return $this->json(['status' => 'error', 'errors' => $errors], 400);
        }

        $updated = $this->userService->updateUser($user, $data);

        return $this->json(['status' => 'success', 'data' => $updated]);
    }

    #[Route('/{id}/delete', methods: ['DELETE'])]
    public function delete(User $user): Response
    {
        $this->userService->deleteUser($user);

        return $this->json(['status' => 'success']);
    }
}
