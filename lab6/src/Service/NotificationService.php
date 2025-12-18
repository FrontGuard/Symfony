<?php

namespace App\Service;

use App\Entity\Notification;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\NotificationRepository;

class NotificationService
{
    public function __construct(
        private EntityManagerInterface $em,
        private NotificationRepository $notificationRepository
    ) {}

    public function create(
        User $receiver,
        string $type,
        string $message,
        ?User $sender = null
    ): Notification {
        $notification = new Notification();
        $notification->setUser($receiver);
        $notification->setSender($sender);
        $notification->setType($type);
        $notification->setMessage($message);
        $notification->setCreatedAt(new \DateTimeImmutable());
        $notification->setIsRead(false);

        $this->em->persist($notification);
        $this->em->flush();

        return $notification;
    }

    public function markRead(Notification $notification): Notification
    {
        $notification->setIsRead(true);
        $this->em->flush();

        return $notification;
    }

    public function delete(Notification $notification): void
    {
        $this->em->remove($notification);
        $this->em->flush();
    }

    public function getAllForUser(User $user): array
    {
        return $this->notificationRepository->findBy(
            ['user' => $user],
            ['createdAt' => 'DESC']
        );
    }
}
