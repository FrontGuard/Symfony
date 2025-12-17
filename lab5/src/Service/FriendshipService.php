<?php

namespace App\Service;

use App\Entity\User;
use App\Entity\Friendship;
use Doctrine\ORM\EntityManagerInterface;

class FriendshipService
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}

    public function add(User $a, User $b): Friendship
    {
        $f = new Friendship();
        $f->setUserOne($a);
        $f->setUserTwo($b);
        $f->setCreatedAt(new \DateTimeImmutable());

        $this->em->persist($f);
        $this->em->flush();

        return $f;
    }

    public function delete(Friendship $f): void
    {
        $this->em->remove($f);
        $this->em->flush();
    }
}
