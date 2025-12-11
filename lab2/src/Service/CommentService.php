<?php

namespace App\Service;

use App\Entity\Comment;
use App\Entity\User;
use App\Entity\Post;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\CommentRepository;

class CommentService
{
    public function __construct(
        private EntityManagerInterface $em,
        private CommentRepository $commentRepository
    ) {}

    public function create(User $user, Post $post, string $content): Comment
    {
        $comment = new Comment();
        $comment->setUser($user);
        $comment->setPost($post);
        $comment->setContent($content);
        $comment->setCreatedAt(new \DateTimeImmutable());

        $this->em->persist($comment);
        $this->em->flush();

        return $comment;
    }

    public function update(Comment $comment): Comment
    {
        $this->em->flush();
        return $comment;
    }

    public function delete(Comment $comment): void
    {
        $this->em->remove($comment);
        $this->em->flush();
    }

    public function getAll(): array
    {
        return $this->commentRepository->findAll();
    }
}
