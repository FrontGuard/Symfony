<?php

namespace App\EventListener;

use App\Entity\User;
use Doctrine\ORM\Event\PostUpdateEventArgs;
use Doctrine\ORM\Events;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;

#[AsDoctrineListener(event: Events::postUpdate)]
class UserUpdateListener
{
    public function postUpdate(PostUpdateEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!$entity instanceof User) {
            return;
        }

        $changedFields = array_keys($args->getEntityChangeSet());

        if (in_array('roles', $changedFields, true)) {
            // приклад реакції на зміну ролі
            // можна логувати, створювати нотифікацію, тощо
        }
    }
}
