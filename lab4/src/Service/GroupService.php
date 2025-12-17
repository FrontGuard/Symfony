<?php

namespace App\Service;

use App\Entity\GroupEntity;
use App\Entity\User;
use App\Repository\GroupEntityRepository;
use Doctrine\ORM\EntityManagerInterface;

class GroupService
{
    public function __construct(
        private EntityManagerInterface $em,
        private GroupEntityRepository $groupRepository
    ) {}

    public function create(string $name, User $creator): GroupEntity
    {
        $group = new GroupEntity();
        $group->setName($name);
        $group->setCreatedBy($creator);
        $group->setCreatedAt(new \DateTimeImmutable());

        $this->em->persist($group);
        $this->em->flush();

        return $group;
    }

    public function update(GroupEntity $group): GroupEntity
    {
        $this->em->flush();
        return $group;
    }

    public function delete(GroupEntity $group): void
    {
        $this->em->remove($group);
        $this->em->flush();
    }

    public function getAll(): array
    {
        return $this->groupRepository->findAll();
    }
}
