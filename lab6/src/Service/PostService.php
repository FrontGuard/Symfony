<?php

namespace App\Service;

use App\Entity\Post;
use App\Entity\User;
use App\Repository\PostRepository;
use Doctrine\ORM\EntityManagerInterface;

class PostService
{
    public function __construct(
        private EntityManagerInterface $em,
        private PostRepository $postRepository
    ) {}

    /** Створення поста */
    public function create(User $author, string $title, string $content, ?string $image = null): Post
    {
        $post = new Post();
        $post->setAuthor($author);
        $post->setTitle($title);
        $post->setContent($content);
        $post->setImage($image);
        $post->setCreatedAt(new \DateTimeImmutable());

        $this->em->persist($post);
        $this->em->flush();

        return $post;
    }

    /** Оновлення поста */
    public function update(Post $post): Post
    {
        $this->em->flush();
        return $post;
    }

    /** Видалення поста */
    public function delete(Post $post): void
    {
        $this->em->remove($post);
        $this->em->flush();
    }

    /** Отримання всіх постів */
    public function getAll(): array
    {
        return $this->postRepository->findAll();
    }
}
