<?php

namespace App\Service;

use App\Entity\GroupEntity;
use App\Entity\GroupMember;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\GroupMemberRepository;

class GroupMemberService
{
    public function __construct(
        private EntityManagerInterface $em,
        private GroupMemberRepository $groupMemberRepository
    ) {}

    public function addMember(GroupEntity $group, User $user, string $role = 'member'): GroupMember
    {
        $member = new GroupMember();
        $member->setGroupEntity($group);
        $member->setUser($user);
        $member->setRole($role);
        $member->setJoinedAt(new \DateTimeImmutable());

        $this->em->persist($member);
        $this->em->flush();

        return $member;
    }

    public function remove(GroupMember $member): void
    {
        $this->em->remove($member);
        $this->em->flush();
    }

    public function getMembers(GroupEntity $group): array
    {
        return $this->groupMemberRepository->findBy(['groupEntity' => $group]);
    }
}
