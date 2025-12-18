<?php

namespace App\Service;

use App\Entity\Media;
use App\Entity\Post;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\MediaRepository;

class MediaService
{
    public function __construct(
        private EntityManagerInterface $em,
        private MediaRepository $mediaRepository
    ) {}

    public function create(User $user, Post $post, string $url, string $type): Media
    {
        $media = new Media();
        $media->setUser($user);
        $media->setPost($post);
        $media->setUrl($url);
        $media->setType($type);
        $media->setUploadedAt(new \DateTimeImmutable());

        $this->em->persist($media);
        $this->em->flush();

        return $media;
    }

    public function delete(Media $media): void
    {
        $this->em->remove($media);
        $this->em->flush();
    }
}
