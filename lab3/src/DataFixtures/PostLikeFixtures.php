<?php

namespace App\DataFixtures;

use App\Entity\PostLike;
use App\Entity\Post;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class PostLikeFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        $users = $manager->getRepository(User::class)->findAll();
        $posts = $manager->getRepository(Post::class)->findAll();

        if (empty($users) || empty($posts)) {
            throw new \Exception("Users or Posts not found! Run previous fixtures first.");
        }

        foreach ($posts as $post) {
            $likeCount = rand(3, 12); // 3–12 лайків на пост

            for ($i = 0; $i < $likeCount; $i++) {
                $user = $faker->randomElement($users);

                // уникаємо дублювання лайків
                if ($post->getAuthor() === $user) {
                    continue;
                }

                $like = new PostLike();
                $like->setPost($post);
                $like->setUser($user);

                // ❗ ОБОВʼЯЗКОВО! createdAt НЕ МОЖЕ БУТИ NULL
                $like->setCreatedAt(new \DateTimeImmutable());

                $manager->persist($like);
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
