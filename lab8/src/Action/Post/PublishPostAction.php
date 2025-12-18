<?php

namespace App\Action\Post;

use App\Entity\Post;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;

class PublishPostAction
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private Security $security
    ) {}

    public function __invoke(Post $post): Post
    {
        $user = $this->security->getUser();

        if ($post->getAuthor() !== $user) {
            throw new \RuntimeException('You can publish only your own posts.');
        }

        // Тут може бути будь-яка логіка (status, flag і т.д.)
        // Наприклад, просто оновлюємо updatedAt або інше поле

        $this->entityManager->flush();

        return $post;
    }
}
