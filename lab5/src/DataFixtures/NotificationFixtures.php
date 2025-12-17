<?php

namespace App\DataFixtures;

use App\Entity\Notification;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class NotificationFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        $users = $manager->getRepository(User::class)->findAll();

        if (empty($users)) {
            throw new \Exception("No users found! Run UserFixtures first.");
        }

        foreach ($users as $user) {
            $count = rand(2, 4);

            for ($i = 0; $i < $count; $i++) {
                $n = new Notification();
                $n->setType($faker->randomElement(['info', 'friend_request', 'message', 'warning']));
                $n->setMessage($faker->sentence(8));
                $n->setIsRead(false);
                $n->setCreatedAt(new \DateTimeImmutable());
                $n->setUser($user);

                $manager->persist($n);
            }
        }

        $manager->flush();
    }
}
