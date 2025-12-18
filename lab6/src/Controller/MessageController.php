<?php

namespace App\Controller;

use App\Entity\Message;
use App\Repository\MessageRepository;
use App\Service\MessageService;
use App\Validator\MessageValidator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/messages')]
class MessageController extends AbstractController
{
    public function __construct(
        private MessageService $messageService,
        private MessageRepository $repo,
        private MessageValidator $validator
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
    public function show(Message $message): Response
    {
        return $this->json([
            'status' => 'success',
            'data' => $message
        ]);
    }

    #[Route('/send', methods: ['POST'])]
    public function send(Request $req): Response
    {
        $data = json_decode($req->getContent(), true);

        $errors = $this->validator->validateSend($data);
        if ($errors) {
            return $this->json([
                'status' => 'error',
                'errors' => $errors
            ], 400);
        }

        $message = $this->messageService->sendMessage(
            $this->getUser(),
            $data['receiverId'],
            $data['content']
        );

        return $this->json([
            'status' => 'success',
            'data' => $message
        ], 201);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(Message $message): Response
    {
        $this->messageService->delete($message);

        return $this->json(['status' => 'success']);
    }
}
