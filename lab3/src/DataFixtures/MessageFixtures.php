<?php

namespace App\DataFixtures;

use App\Entity\Message;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class MessageFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        $users = $manager->getRepository(User::class)->findAll();

        if (count($users) < 2) {
            throw new \Exception("Need at least 2 users for messages.");
        }

        // Створюємо переписку між випадковими юзерами
        for ($i = 0; $i < 80; $i++) {

            $sender = $faker->randomElement($users);
            $receiver = $faker->randomElement($users);

            // юзер не може писати сам собі
            if ($sender === $receiver) {
                continue;
            }

            $msg = new Message();
            $msg->setSender($sender);
            $msg->setReceiver($receiver);
            $msg->setContent($faker->sentence(12));
            $msg->setCreatedAt(new \DateTimeImmutable());

            $manager->persist($msg);
        }

        $manager->flush();
    }
}
