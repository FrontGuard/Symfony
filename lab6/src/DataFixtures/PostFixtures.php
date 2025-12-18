<?php

namespace App\DataFixtures;

use App\Entity\Post;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Faker\Factory;

class PostFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        // отримуємо всіх користувачів
        $users = $manager->getRepository(User::class)->findAll();

        if (empty($users)) {
            throw new \Exception("No users found! Run UserFixtures first.");
        }

        foreach ($users as $user) {
            $postCount = rand(3, 6);

            for ($i = 0; $i < $postCount; $i++) {
                $post = new Post();
                $post->setTitle($faker->sentence(5));
                $post->setContent($faker->paragraph(6));
                $post->setImage($faker->imageUrl(800, 600, 'cats', true));
                $post->setCreatedAt(new \DateTimeImmutable());
                $post->setAuthor($user);

                $manager->persist($post);
            }
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class
        ];
    }
}
