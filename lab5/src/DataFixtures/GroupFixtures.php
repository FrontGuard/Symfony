<?php

namespace App\DataFixtures;

use App\Entity\GroupEntity;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Faker\Factory;

class GroupFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();
        $users = $manager->getRepository(User::class)->findAll();

        if (empty($users)) {
            throw new \Exception("Users not found! Run UserFixtures first.");
        }

        // створимо 5 випадкових груп
        for ($i = 0; $i < 5; $i++) {
            $group = new GroupEntity();
            $group->setName($faker->words(3, true));
            $group->setDescription($faker->sentence(10));
            $group->setCreatedAt(new \DateTimeImmutable());
            $group->setOwner($faker->randomElement($users));

            $manager->persist($group);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}
