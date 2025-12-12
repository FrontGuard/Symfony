<?php

namespace App\Service;

use App\Entity\Post;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class PostService
{
    public function __construct(
        private EntityManagerInterface $em,
        private RequestCheckerService $checker,
        private ValidatorInterface $validator
    ) {}

    public function create(User $author, array $data): Post
    {
        // Required fields
        $this->checker->checkRequired($data, ['title', 'content']);

        $post = new Post();
        $post->setAuthor($author);
        $post->setTitle($data['title']);
        $post->setContent($data['content']);
        $post->setImage($data['image'] ?? null);
        $post->setCreatedAt(new \DateTimeImmutable());

        $errors = $this->validator->validate($post);
        if (count($errors) > 0) {
            throw new \RuntimeException($errors->get(0)->getMessage());
        }

        $this->em->persist($post);
        $this->em->flush();

        return $post;
    }

    public function update(Post $post, array $data): Post
    {
        foreach ($data as $field => $value) {
            $method = 'set' . ucfirst($field);
            if (method_exists($post, $method)) {
                $post->$method($value);
            }
        }

        $errors = $this->validator->validate($post);
        if (count($errors) > 0) {
            throw new \RuntimeException($errors->get(0)->getMessage());
        }

        $this->em->flush();

        return $post;
    }

    public function delete(Post $post): void
    {
        $this->em->remove($post);
        $this->em->flush();
    }
}
