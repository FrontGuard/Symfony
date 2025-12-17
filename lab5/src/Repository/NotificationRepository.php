<?php

namespace App\Repository;

use App\Entity\Notification;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

class NotificationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Notification::class);
    }

    public function getAllNotificationsByFilter(array $filters, int $itemsPerPage, int $page): array
    {
        $qb = $this->createQueryBuilder('n');

        if (!empty($filters['user'])) {
            $qb->andWhere('n.user = :user')
                ->setParameter('user', $filters['user']);
        }

        if (!empty($filters['type'])) {
            $qb->andWhere('n.type = :type')
                ->setParameter('type', $filters['type']);
        }

        if (array_key_exists('isRead', $filters)) {
            $qb->andWhere('n.isRead = :isRead')
                ->setParameter('isRead', (bool) $filters['isRead']);
        }

        if (!empty($filters['message'])) {
            $qb->andWhere('n.message LIKE :message')
                ->setParameter('message', '%' . $filters['message'] . '%');
        }

        $qb->orderBy('n.createdAt', 'DESC');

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
