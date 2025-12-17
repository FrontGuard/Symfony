<?php

namespace App\DataFixtures;

use App\Entity\Media;
use App\Entity\Post;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Faker\Factory;

class MediaFixtures extends Fixture implements DependentFixtureInterface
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

            $mediaCount = rand(1, 3); // 1-3 медіафайли на пост

            for ($i = 0; $i < $mediaCount; $i++) {
                $media = new Media();
                $media->setUrl($faker->imageUrl(800, 600, 'nature', true));
                $media->setType($faker->randomElement(['image', 'video']));
                $media->setUploadedAt(new \DateTimeImmutable());
                $media->setUser($post->getAuthor());
                $media->setPost($post);

                $manager->persist($media);
            }
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            PostFixtures::class
        ];
    }
}
