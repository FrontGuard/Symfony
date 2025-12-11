<?php

namespace App\Service;

use App\Entity\Post;
use App\Entity\User;
use App\Entity\PostLike;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\PostLikeRepository;

class PostLikeService
{
    public function __construct(
        private EntityManagerInterface $em,
        private PostLikeRepository $postLikeRepository
    ) {}

    /** Toggle */
    public function toggle(User $user, Post $post): bool
    {
        $existing = $this->postLikeRepository->findOneBy([
            'user' => $user,
            'post' => $post
        ]);

        if ($existing) {
            $this->em->remove($existing);
            $this->em->flush();
            return false; // unlike
        }

        $like = new PostLike();
        $like->setUser($user);
        $like->setPost($post);
        $like->setCreatedAt(new \DateTimeImmutable());

        $this->em->persist($like);
        $this->em->flush();

        return true; // liked
    }
}
