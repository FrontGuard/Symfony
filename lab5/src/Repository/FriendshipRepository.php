<?php

namespace App\Repository;

use App\Entity\Friendship;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

class FriendshipRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Friendship::class);
    }

    public function getAllFriendshipsByFilter(array $filters, int $itemsPerPage, int $page): array
    {
        $qb = $this->createQueryBuilder('f');

        if (!empty($filters['user'])) {
            $qb->andWhere('f.user = :user')
                ->setParameter('user', $filters['user']);
        }

        if (!empty($filters['friend'])) {
            $qb->andWhere('f.friend = :friend')
                ->setParameter('friend', $filters['friend']);
        }

        if (!empty($filters['status'])) {
            $qb->andWhere('f.status = :status')
                ->setParameter('status', $filters['status']);
        }

        $qb->orderBy('f.createdAt', 'DESC');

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
