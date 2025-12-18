<?php

namespace App\Repository;

use App\Entity\Comment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

class CommentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Comment::class);
    }

    public function getAllCommentsByFilter(array $filters, int $itemsPerPage, int $page): array
    {
        $qb = $this->createQueryBuilder('c');

        if (!empty($filters['content'])) {
            $qb->andWhere('c.content LIKE :content')
                ->setParameter('content', '%' . $filters['content'] . '%');
        }

        if (!empty($filters['author'])) {
            $qb->andWhere('c.author = :author')
                ->setParameter('author', $filters['author']);
        }

        if (!empty($filters['post'])) {
            $qb->andWhere('c.post = :post')
                ->setParameter('post', $filters['post']);
        }

        $qb->orderBy('c.createdAt', 'DESC');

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
