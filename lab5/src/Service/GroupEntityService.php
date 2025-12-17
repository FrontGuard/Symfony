<?php

namespace App\Service;

use App\Entity\GroupEntity;
use App\Entity\User;
use App\Repository\GroupEntityRepository;
use Doctrine\ORM\EntityManagerInterface;

class GroupEntityService
{
    public function __construct(
        private EntityManagerInterface $em,
        private GroupEntityRepository $repo
    ) {}

    public function create(string $name, ?string $description, User $owner): GroupEntity
    {
        $group = new GroupEntity();
        $group->setName($name);
        $group->setDescription($description);
        $group->setOwner($owner);
        $group->setCreatedAt(new \DateTimeImmutable());

        $this->em->persist($group);
        $this->em->flush();

        return $group;
    }

    public function delete(GroupEntity $group): void
    {
        $this->em->remove($group);
        $this->em->flush();
    }
}
