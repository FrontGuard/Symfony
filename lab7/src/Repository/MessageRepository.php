<?php

namespace App\Repository;

use App\Entity\Message;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

class MessageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Message::class);
    }

    public function getAllMessagesByFilter(array $filters, int $itemsPerPage, int $page): array
    {
        $qb = $this->createQueryBuilder('msg');

        if (!empty($filters['content'])) {
            $qb->andWhere('msg.content LIKE :content')
                ->setParameter('content', '%' . $filters['content'] . '%');
        }

        if (!empty($filters['sender'])) {
            $qb->andWhere('msg.sender = :sender')
                ->setParameter('sender', $filters['sender']);
        }

        if (!empty($filters['receiver'])) {
            $qb->andWhere('msg.receiver = :receiver')
                ->setParameter('receiver', $filters['receiver']);
        }

        if (array_key_exists('isRead', $filters)) {
            if ($filters['isRead']) {
                $qb->andWhere('msg.readAt IS NOT NULL');
            } else {
                $qb->andWhere('msg.readAt IS NULL');
            }
        }

        $qb->orderBy('msg.createdAt', 'DESC');

        $paginator = new Paginator($qb);
        $totalItems = count($paginator);
        $totalPages = (int) ceil($totalItems / $itemsPerPage);

        $qb->setFirstResult($itemsPerPage * ($page - 1))
            ->setMaxResults($itemsPerPage);

        return [
            'items' => iterator_to_array($paginator),
            'totalItems' => $totalItems,
            'totalPageCount' => $totalPages,
        ];
    }
}
