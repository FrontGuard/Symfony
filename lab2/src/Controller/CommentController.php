<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Repository\CommentRepository;
use App\Service\CommentService;
use App\Validator\CommentValidator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/comments')]
class CommentController extends AbstractController
{
    public function __construct(
        private CommentService $commentService,
        private CommentRepository $repo,
        private CommentValidator $validator
    ) {}

    #[Route('', methods: ['GET'])]
    public function index()
    {
        return $this->json(['status' => 'success', 'data' => $this->repo->findAll()]);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(Comment $comment)
    {
        return $this->json(['status' => 'success', 'data' => $comment]);
    }

    #[Route('/create', methods: ['POST'])]
    public function create(Request $req)
    {
        $data = json_decode($req->getContent(), true);

        // VALIDATION
        $errors = $this->validator->validateCreate($data);
        if ($errors) {
            return $this->json(['status' => 'error', 'errors' => $errors], 400);
        }

        $comment = $this->commentService->createComment(
            $this->getUser(),
            $data['postId'],
            $data['text']
        );

        return $this->json(['status' => 'success', 'data' => $comment], 201);
    }

    #[Route('/{id}/update', methods: ['PUT'])]
    public function update(Comment $comment, Request $req)
    {
        $data = json_decode($req->getContent(), true);

        // VALIDATION
        $errors = $this->validator->validateUpdate($data);
        if ($errors) {
            return $this->json(['status' => 'error', 'errors' => $errors], 400);
        }

        $updated = $this->commentService->updateComment($comment, $data);

        return $this->json(['status' => 'success', 'data' => $updated]);
    }

    #[Route('/{id}/delete', methods: ['DELETE'])]
    public function delete(Comment $comment)
    {
        $this->commentService->deleteComment($comment);

        return $this->json(['status' => 'success']);
    }
}
