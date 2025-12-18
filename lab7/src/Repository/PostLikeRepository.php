<?php

namespace App\Repository;

use App\Entity\PostLike;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

class PostLikeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PostLike::class);
    }

    public function getAllPostLikesByFilter(array $filters, int $itemsPerPage, int $page): array
    {
        $qb = $this->createQueryBuilder('pl');

        if (!empty($filters['user'])) {
            $qb->andWhere('pl.user = :user')
                ->setParameter('user', $filters['user']);
        }

        if (!empty($filters['post'])) {
            $qb->andWhere('pl.post = :post')
                ->setParameter('post', $filters['post']);
        }

        $qb->orderBy('pl.createdAt', 'DESC');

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
