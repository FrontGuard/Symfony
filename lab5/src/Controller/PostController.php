<?php

namespace App\Controller;

use App\Entity\Post;
use App\Repository\PostRepository;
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
        private PostRepository $repo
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
    public function show(Post $post): Response
    {
        return $this->json([
            'status' => 'success',
            'data' => $post
        ]);
    }

    #[Route('/create', methods: ['POST'])]
    public function create(Request $req): Response
    {
        $data = json_decode($req->getContent(), true);

        $post = $this->postService->createPost(
            $this->getUser(),
            $data['title'],
            $data['content'],
            $data['image'] ?? null
        );

        return $this->json([
            'status' => 'success',
            'data' => $post
        ], 201);
    }

    #[Route('/{id}/update', methods: ['PUT'])]
    public function update(Post $post, Request $req): Response
    {
        $data = json_decode($req->getContent(), true);

        $updated = $this->postService->updatePost($post, $data);

        return $this->json([
            'status' => 'success',
            'data' => $updated
        ]);
    }

    #[Route('/{id}/delete', methods: ['DELETE'])]
    public function delete(Post $post): Response
    {
        $this->postService->deletePost($post);

        return $this->json(['status' => 'success']);
    }
}
