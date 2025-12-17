<?php

namespace App\Controller;

use App\Entity\Post;
use App\Service\PostLikeService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/likes')]
class LikeController extends AbstractController
{
    public function __construct(
        private PostLikeService $service
    ) {}

    #[Route('/toggle/{post}', methods: ['POST'])]
    public function toggle(Post $post): Response
    {
        $result = $this->service->toggleLike($this->getUser(), $post);

        return $this->json([
            'status' => 'success',
            'data' => $result
        ]);
    }
}
