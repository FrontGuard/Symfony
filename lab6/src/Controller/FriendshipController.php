<?php

namespace App\Controller;

use App\Entity\Friendship;
use App\Repository\FriendshipRepository;
use App\Service\FriendshipService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/friendships')]
class FriendshipController extends AbstractController
{
    public function __construct(
        private FriendshipService $friendshipService,
        private FriendshipRepository $repo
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

    #[Route('/{id}', methods: ['GET'])]
    public function show(Friendship $friendship): Response
    {
        return $this->json([
            'status' => 'success',
            'data' => $friendship
        ]);
    }

    #[Route('/send-request', methods: ['POST'])]
    public function sendRequest(Request $req): Response
    {
        $data = json_decode($req->getContent(), true);

        $friendship = $this->friendshipService->sendRequest(
            $this->getUser(),
            $data['targetUserId']
        );

        return $this->json([
            'status' => 'success',
            'data' => $friendship
        ], 201);
    }

    #[Route('/{id}/accept', methods: ['POST'])]
    public function accept(Friendship $friendship): Response
    {
        $accepted = $this->friendshipService->acceptRequest($friendship);

        return $this->json([
            'status' => 'success',
            'data' => $accepted
        ]);
    }

    #[Route('/{id}/reject', methods: ['POST'])]
    public function reject(Friendship $friendship): Response
    {
        $this->friendshipService->rejectRequest($friendship);

        return $this->json(['status' => 'success']);
    }

    #[Route('/{id}/delete', methods: ['DELETE'])]
    public function delete(Friendship $friendship): Response
    {
        $this->friendshipService->deleteFriendship($friendship);

        return $this->json(['status' => 'success']);
    }
}
