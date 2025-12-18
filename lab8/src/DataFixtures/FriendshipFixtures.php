<?php

namespace App\DataFixtures;

use App\Entity\Friendship;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class FriendshipFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        $users = $manager->getRepository(User::class)->findAll();

        if (count($users) < 2) {
            throw new \Exception("Need at least 2 users for friendships.");
        }

        // Створюємо дружбу між випадковими користувачами
        for ($i = 0; $i < 40; $i++) {

            $user1 = $faker->randomElement($users);
            $user2 = $faker->randomElement($users);

            // Уникнення дружби юзера сам з собою
            if ($user1 === $user2) {
                continue;
            }

            $friendship = new Friendship();
            $friendship->setUser($user1);
            $friendship->setFriend($user2);

            // випадковий статус
            $friendship->setStatus($faker->randomElement([
                'pending',
                'accepted',
                'rejected'
            ]));

            $friendship->setCreatedAt(new \DateTimeImmutable());

            $manager->persist($friendship);
        }

        $manager->flush();
    }
}
