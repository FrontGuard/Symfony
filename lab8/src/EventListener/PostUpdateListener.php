<?php

namespace App\EventListener;

use App\Entity\Post;
use App\Entity\Notification;
use Doctrine\ORM\Event\PostUpdateEventArgs;
use Doctrine\ORM\Events;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;

#[AsDoctrineListener(event: Events::postUpdate)]
class PostUpdateListener
{
    public function postUpdate(PostUpdateEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!$entity instanceof Post) {
            return;
        }

        $em = $args->getObjectManager();

        $notification = new Notification();
        $notification->setUser($entity->getAuthor());
        $notification->setMessage('Your post has been updated');

        $em->persist($notification);
        $em->flush();
    }
}
