<?php

namespace App\Service;

use App\Entity\Message;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\MessageRepository;

class MessageService
{
    public function __construct(
        private EntityManagerInterface $em,
        private MessageRepository $messageRepository
    ) {}

    public function send(User $sender, User $receiver, string $content): Message
    {
        $msg = new Message();
        $msg->setSender($sender);
        $msg->setReceiver($receiver);
        $msg->setContent($content);
        $msg->setCreatedAt(new \DateTimeImmutable());

        $this->em->persist($msg);
        $this->em->flush();

        return $msg;
    }
}
