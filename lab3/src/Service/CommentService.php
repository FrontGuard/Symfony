<?php

namespace App\Service;

use App\Entity\Comment;
use App\Entity\User;
use App\Entity\Post;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use App\Service\RequestCheckerService;

class CommentService
{
    public function __construct(
        private EntityManagerInterface $em,
        private RequestCheckerService $checker,
        private ValidatorInterface $validator
    ) {}

    public function create(User $author, Post $post, array $data): Comment
    {
        // Required fields
        $this->checker->checkRequired($data, ['content']);

        $comment = new Comment();
        $comment->setAuthor($author);
        $comment->setPost($post);
        $comment->setContent($data['content']);
        $comment->setCreatedAt(new \DateTimeImmutable());

        // Validation
        $errors = $this->validator->validate($comment);
        if (count($errors) > 0) {
            throw new \RuntimeException($errors->get(0)->getMessage());
        }

        $this->em->persist($comment);
        $this->em->flush();

        return $comment;
    }

    public function update(Comment $comment, array $data): Comment
    {
        foreach ($data as $field => $value) {
            $method = 'set' . ucfirst($field);
            if (method_exists($comment, $method)) {
                $comment->$method($value);
            }
        }

        $errors = $this->validator->validate($comment);
        if (count($errors) > 0) {
            throw new \RuntimeException($errors->get(0)->getMessage());
        }

        $this->em->flush();
        return $comment;
    }

    public function delete(Comment $comment): void
    {
        $this->em->remove($comment);
        $this->em->flush();
    }
}
