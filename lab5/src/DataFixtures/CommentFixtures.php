<?php

namespace App\DataFixtures;

use App\Entity\Comment;
use App\Entity\Post;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Faker\Factory;

class CommentFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        $users = $manager->getRepository(User::class)->findAll();
        $posts = $manager->getRepository(Post::class)->findAll();

        if (empty($users) || empty($posts)) {
            throw new \Exception("Users or posts not found. Load UserFixtures and PostFixtures first.");
        }

        foreach ($posts as $post) {
            // кожному посту створимо 2–8 коментарів
            $commentCount = rand(2, 8);

            for ($i = 0; $i < $commentCount; $i++) {
                $comment = new Comment();
                $comment->setContent($faker->sentence(10));
                $comment->setCreatedAt(new \DateTimeImmutable());
                $comment->setAuthor($faker->randomElement($users));
                $comment->setPost($post);

                $manager->persist($comment);
            }
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            PostFixtures::class,
        ];
    }
}
