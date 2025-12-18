<?php

namespace App\DataFixtures;

use App\Entity\GroupEntity;
use App\Entity\GroupMember;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class GroupMemberFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $groups = $manager->getRepository(GroupEntity::class)->findAll();
        $users = $manager->getRepository(User::class)->findAll();

        foreach ($groups as $group) {

            $memberCount = rand(3, 6);

            for ($i = 0; $i < $memberCount; $i++) {
                $member = new GroupMember();
                $member->setGroup($group);
                $member->setUser($users[array_rand($users)]);
                $member->setJoinedAt(new \DateTimeImmutable());

                $manager->persist($member);
            }
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            GroupFixtures::class,
            UserFixtures::class
        ];
    }
}
