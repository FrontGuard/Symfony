<?php

namespace App\Controller;

use App\Entity\Notification;
use App\Repository\NotificationRepository;
use App\Service\NotificationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/notifications')]
class NotificationController extends AbstractController
{
    public function __construct(
        private NotificationService $service,
        private NotificationRepository $repo
    ) {}

    #[Route('', methods: ['GET'])]
    public function index(Request $request): Response
    {
        $filters = $request->query->all();
        $filters['user'] = $this->getUser();

        $result = $this->repo->getAllByFilter($filters);

        return $this->json([
            'status' => 'success',
            'data' => $result['items'],
            'pagination' => $result['pagination']
        ]);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(Notification $notification): Response
    {
        return $this->json([
            'status' => 'success',
            'data' => $notification
        ]);
    }

    #[Route('/{id}/read', methods: ['POST'])]
    public function markRead(Notification $notification): Response
    {
        $this->service->markAsRead($notification);

        return $this->json(['status' => 'success']);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(Notification $notification): Response
    {
        $this->service->delete($notification);

        return $this->json(['status' => 'success']);
    }
}
