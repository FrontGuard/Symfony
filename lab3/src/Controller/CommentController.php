<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Repository\CommentRepository;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use App\Service\CommentService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/comments')]
class CommentController extends AbstractController
{
    public function __construct(
        private CommentService $commentService,
        private CommentRepository $commentRepo,
        private UserRepository $userRepo,
        private PostRepository $postRepo
    ) {}

    #[Route('', methods: ['GET'])]
    public function index(): Response
    {
        return $this->json($this->commentRepo->findAll());
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): Response
    {
        $comment = $this->commentRepo->find($id);

        if (!$comment) {
            return $this->json(['error' => 'Comment not found'], 404);
        }

        return $this->json($comment);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $req): Response
    {
        $data = json_decode($req->getContent(), true);

        // Тимчасово автор = User id=1
        $author = $this->userRepo->find(1);

        if (!$author) {
            return $this->json(['error' => 'Default author (id=1) not found'], 400);
        }

        if (!isset($data['postId'])) {
            return $this->json(['error' => 'postId is required'], 400);
        }

        $post = $this->postRepo->find($data['postId']);

        if (!$post) {
            return $this->json(['error' => 'Post not found'], 404);
        }

        $comment = $this->commentService->create($author, $post, $data);

        return $this->json($comment, 201);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $req): Response
    {
        $comment = $this->commentRepo->find($id);

        if (!$comment) {
            return $this->json(['error' => 'Comment not found'], 404);
        }

        $data = json_decode($req->getContent(), true);

        $updated = $this->commentService->update($comment, $data);

        return $this->json($updated);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): Response
    {
        $comment = $this->commentRepo->find($id);

        if (!$comment) {
            return $this->json(['error' => 'Comment not found'], 404);
        }

        $this->commentService->delete($comment);

        return $this->json(['status' => 'success']);
    }
}
