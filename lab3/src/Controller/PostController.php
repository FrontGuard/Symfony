<?php

namespace App\Controller;

use App\Entity\Post;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use App\Service\PostService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/posts')]
class PostController extends AbstractController
{
    public function __construct(
        private PostService $postService,
        private PostRepository $postRepo,
        private UserRepository $userRepo
    ) {}

    #[Route('', methods: ['GET'])]
    public function index(): Response
    {
        return $this->json($this->postRepo->findAll());
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): Response
    {
        $post = $this->postRepo->find($id);

        if (!$post) {
            return $this->json(['error' => 'Post not found'], 404);
        }

        return $this->json($post);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $req): Response
    {
        $data = json_decode($req->getContent(), true);

        // Тимчасово автор = id=1 (бо у тебе немає login system)
        $author = $this->userRepo->find(1);

        if (!$author) {
            return $this->json(["error" => "Default author (id=1) not found"], 400);
        }

        $post = $this->postService->create($author, $data);

        return $this->json($post, 201);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $req): Response
    {
        $post = $this->postRepo->find($id);

        if (!$post) {
            return $this->json(['error' => 'Post not found'], 404);
        }

        $data = json_decode($req->getContent(), true);

        $updated = $this->postService->update($post, $data);

        return $this->json($updated);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): Response
    {
        $post = $this->postRepo->find($id);

        if (!$post) {
            return $this->json(['error' => 'Post not found'], 404);
        }

        $this->postService->delete($post);

        return $this->json(['status' => 'success']);
    }
}
